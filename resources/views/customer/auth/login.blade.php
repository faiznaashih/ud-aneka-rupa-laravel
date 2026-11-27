@extends('layouts.shop')

@section('title', 'Masuk')

@section('content')

<section class="py-5" style="background:var(--light-bg);min-height:70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">

                <div class="text-center mb-4">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo UD Aneka Rupa" class="mb-3"
                         style="width:84px;height:84px;object-fit:contain;">
                    <h1 class="h3 fw-800 mb-1">Masuk ke Akun</h1>
                    <p class="text-muted mb-0">Lihat riwayat pesanan dan pesan lebih cepat</p>
                </div>

                <div class="form-card">

                    @if (session('status'))
                    <div class="alert alert-success rounded-3">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('status') }}
                    </div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        {{ $errors->first() }}
                    </div>
                    @endif

                    @include('customer.auth.partials.google-button')

                    <form method="POST" action="{{ route('customer.login.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="border:2px solid #E7E5E4;border-right:0;background:var(--light-bg);">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email" name="email" autocomplete="email" class="form-control" style="border-left:0;"
                                       placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="border:2px solid #E7E5E4;border-right:0;background:var(--light-bg);">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" name="password" autocomplete="current-password" class="form-control" style="border-left:0;"
                                       placeholder="Masukkan password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-custom w-100 justify-content-center py-3" style="display:flex;">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk
                        </button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center mb-0 text-muted small">
                        Belum punya akun?
                        <a href="{{ route('customer.register') }}" class="fw-700" style="color:var(--primary);">Daftar sekarang</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
