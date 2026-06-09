@extends('layouts.auth')

@section('title', 'Login Petugas')

@section('content')
<div class="card card-custom overflow-hidden" style="max-width: 440px; width: 100%;">
    
    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
        <div class="p-3 bg-white bg-opacity-10 d-inline-block rounded-3 mb-2">
            <i class="fa-solid fa-shield-halved fs-3 text-white"></i>
        </div>
        <h5 class="fw-bold m-0" style="letter-spacing: 0.5px;">KSP SIMPAN PINJAM</h5>
        <p class="text-white-50 small m-0 mt-1">Silakan masukkan akun admin Anda</p>
    </div>

    <div class="card-body p-4">
        
        @if(session('success'))
            <div class="alert alert-success border-0 small rounded-3 mb-4 text-center fw-semibold text-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Email Administrasi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" placeholder="nama@koperasi.id" value="{{ old('email') }}" style="border-radius: 0 10px 10px 0; padding: 10px;" required autofocus>
                </div>
                @error('email')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="••••••••" style="border-radius: 0 10px 10px 0; padding: 10px;" required>
                </div>
                @error('password')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <button type="submit" class="btn btn-success w-100 fw-bold py-2 text-uppercase tracking-wider" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; border-radius: 10px;">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sistem
            </button>
        </form>

    </div>
</div>
@endsection