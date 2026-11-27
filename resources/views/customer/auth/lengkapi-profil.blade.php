@extends('layouts.shop')

@section('title', 'Lengkapi Data')

@section('content')

<section class="py-5" style="background:var(--light-bg);min-height:70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-9">

                <div class="text-center mb-4">
                    @if ($customer->avatar)
                    <img src="{{ $customer->avatar }}" alt="" class="rounded-circle mb-3"
                         style="width:64px;height:64px;object-fit:cover;border:3px solid var(--primary-light);">
                    @else
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo UD Aneka Rupa" class="mb-3"
                         style="width:84px;height:84px;object-fit:contain;">
                    @endif
                    <h1 class="h3 fw-800 mb-1">Lengkapi Data Pengiriman</h1>
                    <p class="text-muted mb-0">Cukup sekali, dipakai untuk semua pesanan Anda berikutnya</p>
                </div>

                <div class="form-card">

                    @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="alert alert-light border rounded-3 small">
                        <i class="fa-brands fa-google me-2" style="color:var(--primary);"></i>
                        Anda masuk sebagai <strong>{{ $customer->email }}</strong>. Google tidak memberikan nomor
                        WhatsApp dan alamat, jadi dua hal itu perlu Anda isi sendiri.
                    </div>

                    <form method="POST" action="{{ route('customer.profil.simpan') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $customer->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="border:2px solid #E7E5E4;border-right:0;background:var(--light-bg);">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                <input type="tel" name="phone" class="form-control" style="border-left:0;"
                                       placeholder="Contoh: 081234567890" value="{{ old('phone', $customer->phone) }}" required autofocus>
                            </div>
                            <div class="form-text">Nomor ini digunakan untuk konfirmasi dan pengiriman pesanan.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Alamat Pengiriman <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="3"
                                      placeholder="Alamat lengkap termasuk kecamatan dan kota..." required>{{ old('address', $customer->address) }}</textarea>
                        </div>

                        <button type="submit" class="btn-primary-custom w-100 justify-content-center py-3" style="display:flex;">
                            <i class="fa-solid fa-check me-2"></i> Simpan dan Lanjutkan
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
