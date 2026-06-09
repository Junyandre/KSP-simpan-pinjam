@extends('layouts.app')

@section('title', 'Manajemen Data Anggota')

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Daftar Anggota Koperasi</h4>
            <p class="text-muted small m-0 mt-1">Kelola hak profil, alamat, dan nomor kontak aktif seluruh nasabah.</p>
        </div>
        <a href="{{ route('anggota.create') }}" class="btn btn-success fw-bold px-4 rounded-3 shadow-sm d-flex align-items-center gap-2" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
            <i class="fa-solid fa-user-plus"></i> Tambah Anggota Baru
        </a>
    </div>

    <div class="card card-custom p-4 bg-white mb-4">
        <form action="{{ route('anggota.index') }}" method="GET">
            <div class="row g-3">
                <div class="col-md-8 col-lg-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari berdasarkan nama atau alamat..." value="{{ $search }}">
                        <button type="submit" class="btn btn-dark fw-bold px-4">Cari</button>
                    </div>
                </div>
                @if($search)
                    <div class="col-md-4 d-flex align-items-center">
                        <a href="{{ route('anggota.index') }}" class="btn btn-light btn-sm text-secondary border fw-semibold"><i class="fa-solid fa-rotate-left me-1"></i> Reset Pencarian</a>
                    </div>
                @endif
            </div>
        </form>
    </div>

    <div class="card card-custom bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle m-0">
                <thead class="table-light border-bottom">
                    <tr>
                        <th class="ps-4 py-3 text-muted text-uppercase small" style="width: 80px; font-weight: 700;">No</th>
                        <th class="py-3 text-muted text-uppercase small" style="width: 140px; font-weight: 700;">ID Anggota</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Nama Lengkap</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Alamat Hunian</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">No. Telepon</th>
                        <th class="pe-4 py-3 text-end text-muted text-uppercase small" style="width: 180px; font-weight: 700;">Aksi Administrasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggota as $index => $item)
                        <tr class="border-bottom">
                            <td class="ps-4 fw-semibold text-secondary">{{ $index + 1 }}</td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 px-2 py-1 font-monospace fw-bold">AGP-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td class="fw-bold text-dark">{{ $item->nama }}</td>
                            <td class="text-muted small">{{ Str::limit($item->alamat, 60) }}</td>
                            <td><a href="tel:{{ $item->no_telepon }}" class="text-decoration-none text-success-emphasis fw-semibold small"><i class="fa-solid fa-phone text-success opacity-50 me-1"></i>{{ $item->no_telepon }}</a></td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('anggota.edit', $item->id) }}" class="btn btn-sm btn-outline-warning rounded-2 d-flex align-items-center gap-1 fw-bold px-2.5">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini? Seluruh riwayat transaksi simpan pinjam milik anggota ini juga akan ikut terhapus otomatis.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 d-flex align-items-center gap-1 fw-bold px-2.5">
                                            <i class="fa-solid fa-trash-can"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="fa-solid fa-user-slash fa-3x opacity-20"></i></div>
                                <span class="text-secondary small fw-medium">Tidak ada data anggota ditemukan dalam sistem.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection