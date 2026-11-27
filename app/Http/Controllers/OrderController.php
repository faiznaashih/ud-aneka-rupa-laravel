<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    // Form Checkout - baca dari keranjang (session)
    public function create(Request $request): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart) && ! session()->has('order_success')) {
            return redirect()->route('products.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = [];
        $total = 0;
        foreach ($cart as $productId => $qty) {
            $product = $products->get($productId);
            if (! $product) {
                continue;
            }
            $subtotal = $product->price * $qty;
            $total += $subtotal;
            $items[] = ['product' => $product, 'qty' => $qty, 'subtotal' => $subtotal];
        }

        return view('orders.create', compact('items', 'total'));
    }

    // Submit Pemesanan - proses semua item di keranjang jadi 1 pesanan
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,20}$/'],
            'address' => ['required', 'string', 'max:1500'],
            'notes' => ['nullable', 'string', 'max:1500'],
            // Metode pembayaran: COD atau transfer bank (default COD)
            'payment_method' => ['nullable', 'in:cod,transfer'],
        ], [
            'phone.regex' => 'Format nomor HP tidak valid.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $paymentMethod = $validated['payment_method'] ?? 'cod';

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        // Validasi stok semua item dulu sebelum simpan apapun
        foreach ($cart as $productId => $qty) {
            $product = $products->get($productId);
            if (! $product || $qty > $product->stock) {
                return back()->withErrors(['quantity' => "Stok \"{$product?->name}\" tidak mencukupi."])->withInput();
            }
        }

        $order = DB::transaction(function () use ($validated, $cart, $products, $paymentMethod) {

            $customer=Auth::guard('customer')->user();
            abort_unless($customer, 401);
            $customer->fill(['name'=>$validated['name'],'phone'=>$validated['phone'],'address'=>$validated['address']])->save();

            $order = Order::create([
                'customer_id' => $customer->id,
                'recipient_name' => $validated['name'],
                'recipient_phone' => $validated['phone'],
                'shipping_address' => $validated['address'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
                'total' => 0,
                'payment_method' => $paymentMethod,
            ]);

            $total = 0;
            foreach ($cart as $productId => $qty) {
                $product = $products->get($productId);
                $subtotal = $product->price * $qty;
                $total += $subtotal;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);

                // Kurangi stok produk sesuai jumlah yang dipesan
                $product->decrement('stock', $qty);
            }

            $order->update(['total' => $total]);

            return $order;
        });

        // Kosongkan keranjang setelah pesanan berhasil
        session()->forget('cart');

        $pesan = $paymentMethod === 'transfer'
            ? 'Pesanan berhasil dibuat. Silakan transfer sesuai total pesanan, lalu unggah bukti transfer di halaman ini.'
            : 'Pesanan berhasil dibuat. Pembayaran dilakukan saat barang diterima (COD).';

        return redirect()
            ->route('customer.orders.show', $order->order_code)
            ->with('success', $pesan);
    }

    // Kompatibilitas alamat lama; rincian pesanan hanya tersedia setelah login.
    public function cekStatus(Request $request): RedirectResponse
    {
        return redirect()->route('customer.orders.index');
    }
}