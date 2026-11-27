@extends('layouts.shop')
@section('title', 'Detail Pesanan')
@section('content')
@php($badge = \App\Support\StatusBadge::map($order->status))
<section class="page-hero"><div class="container">
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}">Pesanan Saya</a></li><li class="breadcrumb-item active">Detail Pesanan</li></ol></nav>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3"><div><h1 class="mb-2">Detail Pesanan</h1><code class="fs-6">{{ $order->order_code }}</code></div><a href="{{ route('customer.orders.invoice', $order->order_code) }}" class="btn-primary-custom d-inline-flex"><i class="fa-solid fa-file-pdf me-2"></i> Unduh Invoice PDF</a></div>
</div></section>
<section class="py-5" style="background:var(--light-bg)"><div class="container"><div class="row g-4">
<div class="col-lg-8"><div class="form-card mb-4">
<div class="d-flex flex-wrap justify-content-between gap-2 mb-4"><div><span class="badge badge-status bg-{{ $badge['bg'] }}">{{ $badge['text'] }}</span></div><span class="text-muted small">{{ $order->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</span></div>
<h2 class="h5 mb-4">Rincian Produk</h2>
@foreach($order->items as $item)<div class="d-flex justify-content-between gap-3 border-bottom pb-3 mb-3"><div><strong>{{ $item->product_name }}</strong><div class="text-muted small">{{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</div></div><strong class="text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></div>@endforeach
<div class="d-flex justify-content-between align-items-center"><strong>Total Pesanan</strong><strong class="fs-4" style="color:var(--primary)">Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
</div>

<div class="form-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 mb-0">Pembayaran</h2>
        @php($warnaBayar = ['lunas' => 'success', 'menunggu_verifikasi' => 'warning', 'ditolak' => 'danger'][$order->payment_status] ?? 'secondary')
        <span class="badge bg-{{ $warnaBayar }}">{{ $order->paymentStatusLabel() }}</span>
    </div>
    <p class="mb-2"><strong>Metode:</strong> {{ $order->paymentMethodLabel() }}</p>

    @if(! $order->isTransfer())
        <p class="mb-0">Pembayaran dilakukan saat barang diterima. Invoice PDF merupakan rincian tagihan, bukan bukti pembayaran lunas.</p>
    @else
        @if($order->payment_status === 'lunas')
            <div class="alert alert-success mb-0">Pembayaran telah diverifikasi pada {{ $order->paid_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB.</div>
        @elseif($order->payment_status === 'menunggu_verifikasi')
            <div class="alert alert-warning mb-0">Bukti transfer sudah diterima dan sedang menunggu verifikasi admin.</div>
        @endif

        @if($order->payment_status === 'ditolak')
            <div class="alert alert-danger">Bukti transfer ditolak: {{ $order->payment_note }}. Silakan unggah ulang bukti yang benar.</div>
        @endif

        @if($order->canUploadProof())
            <div class="p-3 rounded-3 mb-3 small" style="background:var(--light-bg);border:1px dashed var(--primary-light);">
                <div class="text-muted mb-1">Transfer sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> ke:</div>
                <div class="fw-700">{{ config('pembayaran.bank') }} &middot; {{ config('pembayaran.no_rek') }}</div>
                <div>a.n. {{ config('pembayaran.atas_nama') }}</div>
            </div>
            <form method="POST" action="{{ route('customer.orders.proof.store', $order->order_code) }}" enctype="multipart/form-data">
                @csrf
                <label class="form-label">Unggah Bukti Transfer (JPG/PNG, maks. 2 MB)</label>
                <input type="file" name="bukti" accept="image/jpeg,image/png" class="form-control mb-2 @error('bukti') is-invalid @enderror" required>
                @error('bukti')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
                <button type="submit" class="btn-primary-custom d-inline-flex"><i class="fa-solid fa-upload me-2"></i> Kirim Bukti Transfer</button>
            </form>
        @endif

        @if($order->payment_proof)
            <a href="{{ route('customer.orders.proof.show', $order->order_code) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-3"><i class="fa-solid fa-image me-1"></i> Lihat Bukti yang Dikirim</a>
        @endif
    @endif

    @if($order->status === 'dibatalkan')<div class="alert alert-danger mt-3 mb-0">Pesanan ini telah dibatalkan.</div>@endif
</div>
</div>

<div class="col-lg-4"><div class="form-card"><h2 class="h5 mb-4">Data Pengiriman</h2>
<dl><dt class="small text-muted">Nama Penerima</dt><dd>{{ $order->recipient_name ?? $order->customer->name }}</dd><dt class="small text-muted">Nomor WhatsApp</dt><dd>{{ $order->recipient_phone ?? $order->customer->phone }}</dd><dt class="small text-muted">Alamat</dt><dd style="white-space:pre-line">{{ $order->shipping_address ?? $order->customer->address }}</dd>@if($order->notes)<dt class="small text-muted">Catatan</dt><dd style="white-space:pre-line">{{ $order->notes }}</dd>@endif</dl>
<a href="https://wa.me/6281913207335?text={{ urlencode('Halo, saya ingin menanyakan pesanan ' . $order->order_code) }}" target="_blank" rel="noopener" class="btn btn-outline-success w-100"><i class="fab fa-whatsapp me-2"></i> Tanya Pesanan Ini</a>
</div></div>
</div><a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary mt-4">Kembali ke Pesanan Saya</a></div></section>
@endsection