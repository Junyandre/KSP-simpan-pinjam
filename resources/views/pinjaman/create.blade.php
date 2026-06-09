@extends('layouts.app')

@section('title', 'Tambah Pinjaman')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px;">

    <div class="mb-4">
        <a href="{{ route('pinjaman.index') }}" class="btn btn-link text-decoration-none text-muted p-0 fw-semibold mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar</a>
        <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Form Pengajuan Pinjaman</h4>
        <p class="text-muted small m-0 mt-1">Pastikan anggota yang dipilih telah memenuhi kualifikasi batas likuiditas koperasi.</p>
    </div>

    <div class="card card-custom p-4 p-md-5 bg-white">
        <form action="{{ route('pinjaman.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Pilih Anggota Peminjam</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-user"></i></span>
                    <select name="anggota_id" class="form-select bg-light border-start-0 @error('anggota_id') is-invalid @enderror" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                        <option value="" disabled selected>&mdash; Pilih Nama Anggota &mdash;</option>
                        @foreach($anggota as $item)
                            <option value="{{ $item->id }}" {{ old('anggota_id') == $item->id ? 'selected' : '' }}>{{ $item->nama }} (AGP-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }})</option>
                        @endforeach
                    </select>
                </div>
                @error('anggota_id')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Tanggal Pencairan Dana</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-calendar-days"></i></span>
                    <input type="date" name="tanggal_pinjaman" class="form-control bg-light border-start-0 @error('tanggal_pinjaman') is-invalid @enderror" value="{{ old('tanggal_pinjaman', date('Y-m-d')) }}" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                </div>
                @error('tanggal_pinjaman')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nominal Plafon Pinjaman (Rupiah)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-dark fw-bold" style="border-radius: 10px 0 0 10px; font-size: 0.85rem;">Rp</span>
                    <input type="number" name="jumlah_pinjaman" class="form-control bg-light border-start-0 @error('jumlah_pinjaman') is-invalid @enderror" placeholder="Contoh: 5000000" value="{{ old('jumlah_pinjaman') }}" style="border-radius: 0 10px 10px 0; padding: 11px;" min="0" required>
                </div>
                @error('jumlah_pinjaman')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Durasi Tenor Cicilan (Bulan)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    <input type="number" name="lama_angsuran" class="form-control bg-light border-start-0 @error('lama_angsuran') is-invalid @enderror" placeholder="Contoh: 12" value="{{ old('lama_angsuran') }}" style="border-radius: 0 10px 10px 0; padding: 11px;" min="1" required>
                </div>
                @error('lama_angsuran')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <hr class="border-light opacity-100 my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('pinjaman.index') }}" class="btn btn-light border fw-bold px-4 rounded-3 text-secondary">Batal</a>
                <button type="submit" class="btn btn-success fw-bold px-4 rounded-3 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Validasi Kontrak Pinjaman
                </button>
            </div>
        </form>
    </div>

</div>
@endsection