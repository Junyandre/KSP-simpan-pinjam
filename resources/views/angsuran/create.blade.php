@extends('layouts.app')

@section('title', 'Tambah Angsuran')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px;">

    <div class="mb-4">
        <a href="{{ route('angsuran.index') }}" class="btn btn-link text-decoration-none text-muted p-0 fw-semibold mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar</a>
        <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Pencatatan Setoran Angsuran</h4>
        <p class="text-muted small m-0 mt-1">Pilih nomor kontrak pinjaman anggota untuk mengalokasikan dana cicilan secara tepat.</p>
    </div>

    <div class="card card-custom p-4 p-md-5 bg-white">
        <form action="{{ route('angsuran.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Pilih Kontrak Kredit Anggota</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                    <select name="pinjaman_id" class="form-select bg-light border-start-0 @error('pinjaman_id') is-invalid @enderror" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                        <option value="" disabled selected>&mdash; Pilih Kontrak Pinjaman &mdash;</option>
                        @foreach($pinjaman as $item)
                            <option value="{{ $item->id }}" {{ old('pinjaman_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->anggota->nama }} (No. Kontrak: PJM-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}) &mdash; Plafon: Rp{{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('pinjaman_id')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Tanggal Pembayaran Setoran</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-calendar-check"></i></span>
                    <input type="date" name="tanggal_bayar" class="form-control bg-light border-start-0 @error('tanggal_bayar') is-invalid @enderror" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                </div>
                @error('tanggal_bayar')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nominal Jumlah Setoran (Rupiah)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-dark fw-bold" style="border-radius: 10px 0 0 10px; font-size: 0.85rem;">Rp</span>
                    <input type="number" name="jumlah_bayar" class="form-control bg-light border-start-0 @error('jumlah_bayar') is-invalid @enderror" placeholder="Contoh: 450000" value="{{ old('jumlah_bayar') }}" style="border-radius: 0 10px 10px 0; padding: 11px;" min="0" required>
                </div>
                @error('jumlah_bayar')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <hr class="border-light opacity-100 my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('angsuran.index') }}" class="btn btn-light border fw-bold px-4 rounded-3 text-secondary">Batal</a>
                <button type="submit" class="btn btn-success fw-bold px-4 rounded-3 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Cetak Kwitansi Setoran
                </button>
            </div>
        </form>
    </div>

</div>
@endsection