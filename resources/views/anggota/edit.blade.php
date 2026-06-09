@extends('layouts.app')

@section('title', 'Ubah Data Anggota')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px;">

    <div class="mb-4">
        <a href="{{ route('anggota.index') }}" class="btn btn-link text-decoration-none text-muted p-0 fw-semibold mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Batal & Kembali</a>
        <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Pembaruan Profil Anggota</h4>
        <p class="text-muted small m-0 mt-1">Mengubah berkas registrasi fisik milik anggota: <strong class="text-dark">{{ $anggota->nama }}</strong></p>
    </div>

    <div class="card card-custom p-4 p-md-5 bg-white">
        <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
            @csrf @method('PUT') <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nama Lengkap Anggota</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-id-card"></i></span>
                    <input type="text" name="nama" class="form-control bg-light border-start-0 @error('nama') is-invalid @enderror" value="{{ old('nama', $anggota->nama) }}" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                </div>
                @error('nama')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nomor Telepon Aktif</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-square-phone"></i></span>
                    <input type="text" name="no_telepon" class="form-control bg-light border-start-0 @error('no_telepon') is-invalid @enderror" value="{{ old('no_telepon', $anggota->no_telepon) }}" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                </div>
                @error('no_telepon')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Alamat Hunian Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0 align-items-start pt-2.5" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-location-dot"></i></span>
                    <textarea name="alamat" rows="3" class="form-control bg-light border-start-0 @error('alamat') is-invalid @enderror" style="border-radius: 0 10px 10px 0; padding: 11px;" required>{{ old('alamat', $anggota->alamat) }}</textarea>
                </div>
                @error('alamat')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <hr class="border-light opacity-100 my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('anggota.index') }}" class="btn btn-light border fw-bold px-4 rounded-3 text-secondary">Batal</a>
                <button type="submit" class="btn btn-warning fw-bold px-4 rounded-3 shadow-sm text-dark">
                    <i class="fa-solid fa-circle-check me-1"></i> Perbarui Data Anggota
                </button>
            </div>
        </form>
    </div>

</div>
@endsection