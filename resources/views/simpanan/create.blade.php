@extends('layouts.app')

@section('title', 'Catat Simpanan')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px;">

    <div class="mb-4">
        <a href="{{ route('simpanan.index') }}" class="btn btn-link text-decoration-none text-muted p-0 fw-semibold mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar</a>
        <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Pencatatan Simpanan Anggota</h4>
        <p class="text-muted small m-0 mt-1">Gunakan form ini untuk mendokumentasikan dana tabungan modal masuk dari anggota.</p>
    </div>

    <div class="card card-custom p-4 p-md-5 bg-white">
        <form action="{{ route('simpanan.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Pilih Anggota Penyetor</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-user"></i></span>
                    <select name="anggota_id" class="form-select bg-light border-start-0 @error('anggota_id') is-invalid @enderror" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                        <option value="" disabled selected>&mdash; Pilih Nama Anggota &mdash;</option>
                        @foreach($anggota as $item)
                            <option value="{{ $item->id }}" {{ old('anggota_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama }} (AGP-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('anggota_id')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Tanggal Pembukuan Setoran</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-calendar-plus"></i></span>
                    <input type="date" name="tanggal" class="form-control bg-light border-start-0 @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', date('Y-m-d')) }}" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                </div>
                @error('tanggal')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Jenis Simpanan Kas</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-tags"></i></span>
                    <select name="jenis_simpanan" class="form-select bg-light border-start-0 @error('jenis_simpanan') is-invalid @enderror" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                        <option value="" disabled selected>&mdash; Pilih Jenis &mdash;</option>
                        <option value="Pokok" {{ old('jenis_simpanan') == 'Pokok' ? 'selected' : '' }}>Simpanan Pokok</option>
                        <option value="Wajib" {{ old('jenis_simpanan') == 'Wajib' ? 'selected' : '' }}>Simpanan Wajib</option>
                        <option value="Sukarela" {{ old('jenis_simpanan') == 'Sukarela' ? 'selected' : '' }}>Simpanan Sukarela</option>
                    </select>
                </div>
                @error('jenis_simpanan')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nominal Jumlah Setoran (Rupiah)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-dark fw-bold" style="border-radius: 10px 0 0 10px; font-size: 0.85rem;">Rp</span>
                    <input type="number" name="jumlah" class="form-control bg-light border-start-0 @error('jumlah') is-invalid @enderror" placeholder="Contoh: 100000" value="{{ old('jumlah') }}" style="border-radius: 0 10px 10px 0; padding: 11px;" min="0" required>
                </div>
                @error('jumlah')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <hr class="border-light opacity-100 my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('simpanan.index') }}" class="btn btn-light border fw-bold px-4 rounded-3 text-secondary">Batal</a>
                <button type="submit" class="btn btn-success fw-bold px-4 rounded-3 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Cetak Bukti Setoran
                </button>
            </div>
        </form>
    </div>

</div>
@endsection