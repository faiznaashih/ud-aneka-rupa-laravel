<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Admin melihat gambar bukti transfer
    public function showProof(Order $order)
    {
        abort_unless($order->payment_proof && Storage::disk('local')->exists($order->payment_proof), 404);

        return Storage::disk('local')->response($order->payment_proof);
    }

    // Admin menerima atau menolak bukti transfer
    public function verify(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'aksi'   => ['required', 'in:terima,tolak'],
            'alasan' => ['required_if:aksi,tolak', 'nullable', 'string', 'max:255'],
        ], [
            'alasan.required_if' => 'Isi alasan penolakan bukti transfer.',
        ]);

        if ($order->payment_status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu verifikasi pembayaran.');
        }

        if ($validated['aksi'] === 'terima') {
            $order->payment_status = 'lunas';
            $order->paid_at        = now();
            $order->payment_note   = null;
            $pesan = "Pembayaran pesanan {$order->order_code} diterima.";
        } else {
            $order->payment_status = 'ditolak';
            $order->payment_note   = $validated['alasan'];
            $pesan = "Bukti transfer pesanan {$order->order_code} ditolak.";
        }

        $order->save();

        return back()->with('success', $pesan);
    }
}