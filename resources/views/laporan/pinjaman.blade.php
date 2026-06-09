@extends('layouts.app')

@section('title', 'Laporan Data Pinjaman')

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <div>
            <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Laporan Kontrak Pinjaman</h4>
            <p class="text-muted small m-0 mt-1">Audit daftar plafon penyaluran kredit dana pinjaman anggota.</p>
        </div>
        <button onclick="window.print()" class="btn btn-dark fw-bold px-4 rounded-3 shadow-sm d-flex align-items-center gap-2">
            <i class="fa-solid fa-print"></i> Cetak Dokumen / PDF
        </button>
    </div>

    <div class="d-none d-print-block text-center mb-4 border-bottom pb-3">
        <h3 class="fw-bold text-uppercase m-0">Koperasi Simpan Pinjam (KSP Hub)</h3>
        <p class="m-0 text-secondary small">Sistem Informasi Keuangan Eksekutif Internal &mdash; Pekanbaru, Indonesia</p>
        <h5 class="fw-bold text-dark mt-3 text-decoration-underline text-uppercase">Laporan Penyaluran Pembiayaan Pinjaman</h5>
        <small class="text-muted">Tanggal Cetak Dokumen: {{ date('d F Y H:i:s') }}</small>
    </div>

    <div class="card card-custom bg-white overflow-hidden border-print-none shadow-print-none">
        <div class="table-responsive">
            <table class="table table-bordered border-secondary border-opacity-10 align-middle m-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted text-uppercase small text-center" style="width: 70px; font-weight: 700;">No</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">No. Kontrak</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Nama Anggota Peminjam</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Tanggal Cair</th>
                        <th class="py-3 text-muted text-uppercase small text-center" style="font-weight: 700;">Tenor</th>
                        <th class="pe-4 py-3 text-muted text-uppercase small text-end" style="font-weight: 700;">Jumlah Pinjaman</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalPlafon = 0; @endphp
                    @forelse($pinjaman as $index => $item)
                        @php $totalPlafon += $item->jumlah_pinjaman; @endphp
                        <tr>
                            <td class="ps-4 text-center fw-semibold text-secondary">{{ $index + 1 }}</td>
                            <td><span class="font-monospace fw-bold">PJM-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td class="fw-bold text-dark">{{ $item->anggota->nama }}</td>
                            <td class="small">{{ \Carbon\Carbon::parse($item->tanggal_pinjaman)->format('d M Y') }}</td>
                            <td class="text-center small">{{ $item->lama_angsuran }} Bulan</td>
                            <td class="pe-4 text-end fw-bold text-danger">Rp{{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted small">Tidak ada rekap data pinjaman terbit.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light fw-bold border-top">
                    <tr>
                        <td colspan="5" class="ps-4 text-end text-dark text-uppercase small">Total Piutang Penyaluran Kredit:</td>
                        <td class="pe-4 text-end text-danger fs-6">Rp{{ number_format($totalPlafon, 0, ',', '.') }}</td>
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