@extends('layouts.shop')

@section('title', 'Daftar Akun')

@section('content')

<section class="py-5" style="background:var(--light-bg);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-9">

                <div class="text-center mb-4">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo UD Aneka Rupa" class="mb-3"
                         style="width:84px;height:84px;object-fit:contain;">
                    <h1 class="h3 fw-800 mb-1">Daftar Akun</h1>
                    <p class="text-muted mb-0">Satu kali daftar, pesanan berikutnya tinggal konfirmasi</p>
                </div>

                <div class="form-card">

                    @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <strong>Periksa kembali isian Anda:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @include('customer.auth.partials.google-button')

                    <form method="POST" action="{{ route('customer.register.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="border:2px solid #E7E5E4;border-right:0;background:var(--light-bg);">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email" name="email" autocomplete="email" class="form-control" style="border-left:0;"
                                       placeholder="nama@email.com" value="{{ old('email') }}" required>
                            </div>
                            <div class="form-text">Digunakan untuk masuk ke akun pelanggan.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="border:2px solid #E7E5E4;border-right:0;background:var(--light-bg);">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                <input type="tel" name="phone" class="form-control" style="border-left:0;"
                                       placeholder="Contoh: 081234567890" value="{{ old('phone') }}" required>
                            </div>
                            <div class="form-text">Nomor ini digunakan untuk konfirmasi dan pengiriman pesanan.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Pengiriman <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="3"
                                      placeholder="Alamat lengkap termasuk kecamatan dan kota..." required>{{ old('address') }}</textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" autocomplete="new-password" class="form-control" placeholder="Minimal 8 karakter" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ulangi Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" autocomplete="new-password" class="form-control" placeholder="Ketik ulang" required>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-custom w-100 justify-content-center py-3" style="display:flex;">
                            <i class="fa-solid fa-user-plus me-2"></i> Buat Akun
                        </button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center mb-0 text-muted small">
                        Sudah punya akun?
                        <a href="{{ route('customer.login') }}" class="fw-700" style="color:var(--primary);">Masuk di sini</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
