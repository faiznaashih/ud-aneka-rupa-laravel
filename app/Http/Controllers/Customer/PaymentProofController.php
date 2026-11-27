<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentProofController extends Controller
{
    // Pastikan pesanan milik pelanggan yang sedang masuk
    private function pastikanPemilik(Order $order): void
    {
        abort_unless((int) $order->customer_id === (int) Auth::guard('customer')->id(), 404);
    }

    // Pelanggan mengunggah bukti transfer
    public function store(Request $request, Order $order)
    {
        $this->pastikanPemilik($order);

        if (! $order->canUploadProof()) {
            return back()->with('error', 'Bukti transfer tidak dapat diunggah untuk pesanan ini.');
        }

        $request->validate([
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'bukti.required' => 'Pilih foto bukti transfer terlebih dahulu.',
            'bukti.image'    => 'File harus berupa gambar.',
            'bukti.mimes'    => 'Format gambar harus JPG atau PNG.',
            'bukti.max'      => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Hapus bukti lama jika sebelumnya ditolak
        if ($order->payment_proof) {
            Storage::disk('local')->delete($order->payment_proof);
        }

        // Disimpan di storage privat (tidak bisa dibuka langsung lewat URL)
        $path = $request->file('bukti')->store('bukti-transfer', 'local');

        $order->payment_proof  = $path;
        $order->payment_status = 'menunggu_verifikasi';
        $order->payment_note   = null;
        $order->save();

        return back()->with('success', 'Bukti transfer berhasil diunggah. Menunggu verifikasi admin.');
    }

    // Menampilkan gambar bukti transfer milik pelanggan sendiri
    public function show(Order $order)
    {
        $this->pastikanPemilik($order);
        abort_unless($order->payment_proof && Storage::disk('local')->exists($order->payment_proof), 404);

        return Storage::disk('local')->response($order->payment_proof);
    }
}