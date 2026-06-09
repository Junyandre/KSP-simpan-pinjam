@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
<div class="container-fluid p-0">

    <div class="row mb-4">
        <div class="col-12">
            <div class="p-4 rounded-4 shadow-sm text-white d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: 1px solid #334155;">
                <div>
                    <span class="badge bg-success px-3 py-2 text-uppercase mb-2" style="font-size: 10px; font-weight: 700; letter-spacing: 1px;">Sistem Finansial Aktif</span>
                    <h3 class="fw-extrabold m-0" style="letter-spacing: -0.5px;">Selamat Datang di KSP Hub Portal</h3>
                    <p class="text-secondary small m-0 mt-1">Gunakan panel kontrol navigasi kiri untuk memantau sirkulasi kas simpan pinjam secara riil.</p>
                </div>
                <div class="d-none d-md-block text-success opacity-50 pe-3">
                    <i class="fa-solid fa-chart-line fa-3x"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        
        <div class="col-md-6 col-xl-3">
            <div class="card card-custom p-4 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase tracking-wider d-block">Jumlah Anggota</span>
                        <h2 class="fw-extrabold text-dark m-0 mt-2" style="font-weight: 800;">{{ $jumlahAnggota }}</h2>
                        <span class="text-success small fw-semibold d-block mt-1"><i class="fa-solid fa-users me-1"></i> Orang Terdaftar</span>
                    </div>
                    <div class="p-3 bg-success bg-opacity-10 text-success rounded-4 fs-3">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card card-custom p-4 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase tracking-wider d-block">Total Simpanan</span>
                        <h2 class="fw-extrabold text-dark m-0 mt-2" style="font-weight: 800; font-size: 1.45rem;">
                            Rp{{ number_format($totalSimpanan, 0, ',', '.') }}
                        </h2>
                        <span class="text-muted small d-block mt-1" style="font-size: 11px;">Akumulasi Tabungan Kas</span>
                    </div>
                    <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-4 fs-3">
                        <i class="fa-solid fa-piggy-bank"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card card-custom p-4 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase tracking-wider d-block">Total Pinjaman</span>
                        <h2 class="fw-extrabold text-danger m-0 mt-2" style="font-weight: 800; font-size: 1.45rem;">
                            Rp{{ number_format($totalPinjaman, 0, ',', '.') }}
                        </h2>
                        <span class="text-danger small fw-semibold d-block mt-1"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Plafon Kredit</span>
                    </div>
                    <div class="p-3 bg-danger bg-opacity-10 text-danger rounded-4 fs-3">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card card-custom p-4 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase tracking-wider d-block">Total Angsuran</span>
                        <h2 class="fw-extrabold text-info m-0 mt-2" style="font-weight: 800; font-size: 1.45rem;">
                            Rp{{ number_format($totalAngsuran, 0, ',', '.') }}
                        </h2>
                        <span class="text-info small fw-semibold d-block mt-1"><i class="fa-solid fa-circle-check me-1"></i> Dana Kembali</span>
                    </div>
                    <div class="p-3 bg-info bg-opacity-10 text-info rounded-4 fs-3">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-custom bg-white p-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-secondary me-2"></i>Petunjuk Operasional Aplikasi</h5>
                <p class="text-muted small m-0" style="line-height: 1.6;">
                    Sistem Aplikasi Koperasi Simpan Pinjam ini berjalan menggunakan arsitektur <strong>Laravel Eloquent Relational Mapping</strong>. Semua manipulasi data transaksi simpanan, pinjaman modal, serta angsuran pengembalian kredit wajib divalidasi ketat dan terhubung secara berjenjang (*cascade*) ke nomor ID unik database milik Anggota Koperasi. Gunakan menu navigasi di sisi kiri layar untuk melakukan cetak laporan berkas fisik.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection