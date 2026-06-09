@extends('layouts.app')

@section('title', 'Ubah Data Angsuran')

@section('content')
<div class="container-fluid p-0" style="max-width: 800px;">

    <div class="mb-4">
        <a href="{{ route('angsuran.index') }}" class="btn btn-link text-decoration-none text-muted p-0 fw-semibold mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Batalkan Koreksi</a>
        <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Koreksi Slip Angsuran</h4>
        <p class="text-muted small m-0 mt-1">Mengubah rincian setoran milik anggota: <strong class="text-dark">{{ $angsuran->pinjaman->anggota->nama }}</strong></p>
    </div>

    <div class="card card-custom p-4 p-md-5 bg-white">
        <form action="{{ route('angsuran.update', $angsuran->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Kontrak Kredit Terkait (Terkunci)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-lock"></i></span>
                    <select name="pinjaman_id" class="form-select bg-light border-start-0" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                        @foreach($pinjaman as $item)
                            <option value="{{ $item->id }}" {{ old('pinjaman_id', $angsuran->pinjaman_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->anggota->nama }} (No. Kontrak: PJM-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Tanggal Pembayaran Baru</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 10px 0 0 10px;"><i class="fa-solid fa-calendar-check"></i></span>
                    <input type="date" name="tanggal_bayar" class="form-control bg-light border-start-0 @error('tanggal_bayar') is-invalid @enderror" value="{{ old('tanggal_bayar', $angsuran->tanggal_bayar) }}" style="border-radius: 0 10px 10px 0; padding: 11px;" required>
                </div>
                @error('tanggal_bayar')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Nominal Setoran Baru (Rupiah)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-dark fw-bold" style="border-radius: 10px 0 0 10px; font-size: 0.85rem;">Rp</span>
                    <input type="number" name="jumlah_bayar" class="form-control bg-light border-start-0 @error('jumlah_bayar') is-invalid @enderror" value="{{ old('jumlah_bayar', intval($angsuran->jumlah_bayar)) }}" style="border-radius: 0 10px 10px 0; padding: 11px;" min="0" required>
                </div>
                @error('jumlah_bayar')
                    <span class="invalid-feedback d-block small mt-1 fw-semibold" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <hr class="border-light opacity-100 my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('angsuran.index') }}" class="btn btn-light border fw-bold px-4 rounded-3 text-secondary">Batal</a>
                <button type="submit" class="btn btn-warning fw-bold px-4 rounded-3 shadow-sm text-dark">
                    <i class="fa-solid fa-circle-check me-1"></i> Perbarui Slip Angsuran
                </button>
            </div>
        </form>
    </div>

</div>
@endsection