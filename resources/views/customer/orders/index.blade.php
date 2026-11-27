@extends('layouts.shop')

@section('title', 'Pesanan Saya')

@section('content')

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Pesanan Saya</li>
            </ol>
        </nav>
        <h1 class="mb-1"><i class="fa-solid fa-receipt me-2" style="color:var(--primary)!important;"></i> Pesanan Saya</h1>
        <p class="text-muted mb-0">Riwayat dan status seluruh pesanan Anda</p>
    </div>
</section>

<section class="py-5" style="background:var(--light-bg);">
    <div class="container">

        @if ($orders->isEmpty())
        <div class="form-card text-center py-5">
            <i class="fa-solid fa-box-open mb-3" style="font-size:3rem;color:#D6D3D1;"></i>
            <h5 class="fw-700 mb-2">Belum ada pesanan</h5>
            <p class="text-muted mb-4">Pesanan yang Anda buat akan muncul di halaman ini.</p>
            <a href="{{ route('products.index') }}" class="btn-primary-custom d-inline-flex">
                <i class="fa-solid fa-boxes-stacked me-2"></i> Lihat Produk
            </a>
        </div>
        @else

        @foreach ($orders as $order)
        @php($b = \App\Support\StatusBadge::map($order->status))
        <div class="form-card mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3 pb-3 border-bottom">
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <code class="fw-700" style="color:var(--primary);font-size:.9rem;">{{ $order->order_code }}</code>
                        <span class="badge badge-status bg-{{ $b['bg'] }}">{{ $b['text'] }}</span>
			<span class="badge badge-status bg-light text-dark border">{{ $order->isTransfer() ? 'Transfer' : 'COD' }}</span>
			@if ($order->isTransfer())
    				@php($warnaBayar = ['lunas' => 'success', 'menunggu_verifikasi' => 'warning', 'ditolak' => 'danger'][$order->payment_status] ?? 'secondary')
    				<span class="badge badge-status bg-{{ $warnaBayar }}">{{ $order->paymentStatusLabel() }}</span>
			@endif

                    </div>
                    <div class="text-muted small">
                        <i class="fa-regular fa-calendar me-1"></i>
                        {{ $order->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
                    </div>
                </div>
                <div class="text-end">
                    <div class="text-muted small">Total</div>
                    <div class="fw-800 fs-5" style="color:var(--primary);">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="mb-3">
                @foreach ($order->items as $item)
                <div class="d-flex justify-content-between text-muted small mb-1">
                    <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('customer.orders.show', $order->order_code) }}"
                   class="btn btn-outline-secondary btn-sm fw-600" style="border-radius:10px;">
                    <i class="fa-solid fa-eye me-1"></i> Lihat Detail
                </a>

                <a href="{{ route('customer.orders.invoice', $order->order_code) }}" class="btn btn-outline-secondary btn-sm fw-600" style="border-radius:10px;"><i class="fa-solid fa-file-pdf me-1"></i> Unduh Invoice PDF</a>
            </div>
        </div>
        @endforeach

        <div class="mt-4">
            {{ $orders->links() }}
        </div>

        @endif

    </div>
</section>

@endsection
