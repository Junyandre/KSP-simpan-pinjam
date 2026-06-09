@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px;">

    <div class="mb-4">
        <a href="{{ route('anggota.index') }}" class="btn btn-link text-decoration-none text-muted p-0 fw-semibold mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar</a>
        <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Registrasi Anggota Koperasi</h4>
        <p class="text-muted small m-0 mt-1">Masukkan data identitas fisik anggota baru secara valid sesuai kartu identitas resmi.</p>
    </div>

    <div class="card card-custom p-4 p-md-5 bg-white">
        <form action="{{ route('anggota.store') }}" method="POST">
            @csrf <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nama Lengkap Anggota</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-id-card"></i></span>
                    <input type="text" name="nama" class="form-control bg-light border-start-0 @error('nama') is-invalid @enderror" placeholder="Contoh: Muhammad Junyandre" value="{{ old('nama') }}" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                </div>
                @error('nama')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nomor Telepon Aktif</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-square-phone"></i></span>
                    <input type="text" name="no_telepon" class="form-control bg-light border-start-0 @error('no_telepon') is-invalid @enderror" placeholder="Contoh: 0822xxxxxxxx" value="{{ old('no_telepon') }}" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                </div>
                @error('no_telepon')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Alamat Hunian Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0 align-items-start pt-2.5" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-location-dot"></i></span>
                    <textarea name="alamat" rows="3" class="form-control bg-light border-start-0 @error('alamat') is-invalid @enderror" placeholder="Tuliskan alamat domisili lengkap saat ini..." style="border-radius: 0 10px 10px 0; padding: 11px;" required>{{ old('alamat') }}</textarea>
                </div>
                @error('alamat')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <hr class="border-light opacity-100 my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('anggota.index') }}" class="btn btn-light border fw-bold px-4 rounded-3 text-secondary">Batal</a>
                <button type="submit" class="btn btn-success fw-bold px-4 rounded-3 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data Anggota
                </button>
            </div>
        </form>
    </div>

</div>
@endsection