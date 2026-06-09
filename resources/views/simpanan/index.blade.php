@extends('layouts.app')

@section('title', 'Manajemen Data Simpanan')

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-extrabold text-dark m-0" style="letter-spacing: -0.5px;">Riwayat Simpanan Anggota</h4>
            <p class="text-muted small m-0 mt-1">Pantau rincian saldo masuk kas koperasi dari simpanan pokok, wajib, dan sukarela.</p>
        </div>
        <a href="{{ route('simpanan.create') }}" class="btn btn-success fw-bold px-4 rounded-3 shadow-sm d-flex align-items-center gap-2" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
            <i class="fa-solid fa-piggy-bank"></i> Catat Simpanan Baru
        </a>
    </div>

    <div class="card card-custom bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle m-0">
                <thead class="table-light border-bottom">
                    <tr>
                        <th class="ps-4 py-3 text-muted text-uppercase small" style="width: 70px; font-weight: 700;">No</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">No. Transaksi</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Nama Anggota</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Tanggal Buku</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Jenis Simpanan</th>
                        <th class="py-3 text-muted text-uppercase small" style="font-weight: 700;">Jumlah Setoran</th>
                        <th class="pe-4 py-3 text-end text-muted text-uppercase small" style="width: 180px; font-weight: 700;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($simpanan as $index => $item)
                        <tr class="border-bottom">
                            <td class="ps-4 fw-semibold text-secondary">{{ $index + 1 }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 px-2 py-1 font-monospace fw-bold">SMP-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                            <td class="fw-bold text-dark">{{ $item->anggota->nama }}</td>
                            <td class="text-secondary small"><i class="fa-regular fa-calendar me-1 opacity-50"></i>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td>
                                @if($item->jenis_simpanan == 'Pokok')
                                    <span class="badge bg-dark bg-opacity-10 text-dark border border-dark border-opacity-20 px-2.5 py-1 fw-bold">{{ $item->jenis_simpanan }}</span>
                                @elseif($item->jenis_simpanan == 'Wajib')
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-20 px-2.5 py-1 fw-bold">{{ $item->jenis_simpanan }}</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2.5 py-1 fw-bold">{{ $item->jenis_simpanan }}</span>
                                @endif
                            </td>
                            <td class="fw-bold text-success">Rp{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('simpanan.edit', $item->id) }}" class="btn btn-sm btn-outline-warning rounded-2 d-flex align-items-center gap-1 fw-bold px-2.5">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <form action="{{ route('simpanan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data transaksi simpanan ini? Saldo kas simpanan anggota akan berkurang otomatis.');">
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
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="fa-solid fa-piggy-bank fa-3x opacity-20"></i></div>
                                <span class="text-secondary small fw-medium">Belum ada riwayat setoran simpanan masuk.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection