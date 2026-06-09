@extends('layouts.app')

@section('title', 'Laporan Data Angsuran')

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <div>
            <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Laporan Arus Balik Angsuran</h4>
            <p class="text-muted small m-0 mt-1">Audit dokumen pengembalian cicilan dana pinjaman anggota.</p>
        </div>
        <button onclick="window.print()" class="btn btn-dark fw-bold px-4 rounded-3 shadow-sm d-flex align-items-center gap-2">
            <i class="fa-solid fa-print"></i> Cetak Dokumen / PDF
        </button>
    </div>

    <div class="d-none d-print-block text-center mb-4 border-bottom pb-3">
        <h3 class="fw-bold text-uppercase m-0">Koperasi Simpan Pinjam (KSP Hub)</h3>
        <p class="m-0 text-secondary small">Sistem Informasi Keuangan Eksekutif Internal &mdash; Pekanbaru, Indonesia</p>
        <h5 class="fw-bold text-dark mt-3 text-decoration-underline text-uppercase">Laporan Penerimaan Dana Angsuran</h5>
        <small class="text-muted">Tanggal Cetak Dokumen: {{ date('d F Y H:i:s') }}</small>
    </div>

    <div class="card card-custom bg-white overflow-hidden border-print-none shadow-print-none">
        <div class="table-responsive">
            <table class="table table-bordered border-secondary border-opacity-10 align-middle m-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted text-uppercase small text-center" style="width: 70px; font-weight: 700;">No</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">No. Slip Setoran</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">No. Kontrak Kredit</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Nama Lengkap Anggota</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Tanggal Masuk</th>
                        <th class="pe-4 py-3 text-muted text-uppercase small text-end" style="font-weight: 700;">Jumlah Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalKembali = 0; @endphp
                    @forelse($angsuran as $index => $item)
                        @php $totalKembali += $item->jumlah_bayar; @endphp
                        <tr>
                            <td class="ps-4 text-center fw-semibold text-secondary">{{ $index + 1 }}</td>
                            <td><span class="font-monospace fw-bold">AGS-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td><span class="font-monospace text-secondary">PJM-{{ str_pad($item->pinjaman_id, 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td class="fw-bold text-dark">{{ $item->pinjaman->anggota->nama }}</td>
                            <td class="small">{{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y') }}</td>
                            <td class="pe-4 text-end fw-bold text-info">Rp{{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted small">Tidak ada rekapitulasi dana angsuran masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light fw-bold border-top">
                    <tr>
                        <td colspan="5" class="ps-4 text-end text-dark text-uppercase small">Total Arus Dana Kembali (Recovery):</td>
                        <td class="pe-4 text-end text-info fs-6">Rp{{ number_format($totalKembali, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="d-none d-print-block mt-5 pt-4">
        <div class="row justify-content-end">
            <div class="col-4 text-center">
                <p class="m-0 mb-5">Pekanbaru, {{ date('d M Y') }}<br><strong>Petugas Administrasi KSP,</strong></p>
                <div class="border-top border-dark mx-auto w-75 pt-1 fw-bold">{{ auth()->user()->name ?? 'Administrator' }}</div>
            </div>
        </div>
    </div>

</div>
@endsection