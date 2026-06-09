@extends('layouts.app')

@section('title', 'Laporan Data Simpanan')

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <div>
            <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Laporan Keuangan Simpanan</h4>
            <p class="text-muted small m-0 mt-1">Audit berkas transaksi kas masuk modal koperasi dari anggota.</p>
        </div>
        <button onclick="window.print()" class="btn btn-dark fw-bold px-4 rounded-3 shadow-sm d-flex align-items-center gap-2">
            <i class="fa-solid fa-print"></i> Cetak Dokumen / PDF
        </button>
    </div>

    <div class="d-none d-print-block text-center mb-4 border-bottom pb-3">
        <h3 class="fw-bold text-uppercase m-0">Koperasi Simpan Pinjam (KSP Hub)</h3>
        <p class="m-0 text-secondary small">Sistem Informasi Keuangan Eksekutif Internal &mdash; Pekanbaru, Indonesia</p>
        <h5 class="fw-bold text-dark mt-3 text-decoration-underline text-uppercase">Laporan Mutasi Kas Masuk Simpanan</h5>
        <small class="text-muted">Tanggal Cetak Dokumen: {{ date('d F Y H:i:s') }}</small>
    </div>

    <div class="card card-custom bg-white overflow-hidden border-print-none shadow-print-none">
        <div class="table-responsive">
            <table class="table table-bordered border-secondary border-opacity-10 align-middle m-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted text-uppercase small text-center" style="width: 70px; font-weight: 700;">No</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">No. Transaksi</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Nama Anggota</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Tanggal Buku</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Jenis Simpanan</th>
                        <th class="pe-4 py-3 text-muted text-uppercase small text-end" style="font-weight: 700;">Jumlah Setoran</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @forelse($simpanan as $index => $item)
                        @php $grandTotal += $item->jumlah; @endphp
                        <tr>
                            <td class="ps-4 text-center fw-semibold text-secondary">{{ $index + 1 }}</td>
                            <td><span class="font-monospace fw-bold">SMP-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td class="fw-bold text-dark">{{ $item->anggota->nama }}</td>
                            <td class="small">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td>{{ $item->jenis_simpanan }}</td>
                            <td class="pe-4 text-end fw-bold text-success">Rp{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted small">Tidak ada riwayat transaksi simpanan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light fw-bold border-top">
                    <tr>
                        <td colspan="5" class="ps-4 text-end text-dark text-uppercase small">Total Kas Simpanan Masuk:</td>
                        <td class="pe-4 text-end text-success fs-6">Rp{{ number_format($grandTotal, 0, ',', '.') }}</td>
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