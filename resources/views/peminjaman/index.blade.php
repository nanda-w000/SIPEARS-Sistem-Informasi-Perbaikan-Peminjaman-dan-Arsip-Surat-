@extends('layouts.peminjaman')

@section('content')
<div class="container-fluid">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold text-success"><i class="bi bi-box-seam me-2"></i>Daftar Peminjaman Barang</h1>
            <p class="text-muted mb-0">Kelola peminjaman barang inventaris</p>
        </div>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-success" style="min-width: 180px;">
            <i class="bi bi-plus-circle me-1"></i>Pinjam Barang
        </a>
    </div>
    
    {{-- Filter Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="card-title mb-3"><i class="bi bi-funnel me-2"></i>Filter Data</h6>
            <form method="GET" action="{{ route('peminjaman.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="month" class="form-label fw-semibold">Bulan:</label>
                        <select name="month" id="month" class="form-select">
                    @php
                        $months = [
                            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
                            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                            '07' => 'Juli', '08' => 'Agustus', '09' => 'September', 
                            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                        ];
                    @endphp
                    @foreach ($months as $num => $name)
                        <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="year" class="form-label fw-semibold">Tahun:</label>
                        <select name="year" id="year" class="form-select">
                    @php
                        //daftar tahun (misal: 5 tahun ke depan dan 5 tahun ke belakang)
                        $currentYear = date('Y');
                    @endphp
                    @for ($y = $currentYear - 10; $y <= $currentYear + 10; $y++)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                        </select>
                    </div>
                    <div class="col-md-5 d-flex align-items-end">
                        <button type="submit" class="btn btn-success" style="min-width: 180px;">
                            <i class="bi bi-filter-circle me-1"></i>Tampilkan Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Data Table Card --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0" style="width: 60px;">No</th>
                            <th class="border-0">Nama Barang</th>
                            <th class="border-0">Nama Peminjam</th>
                            <th class="border-0 text-center" style="width: 100px;">Total Pinjam</th>
                            <th class="border-0" style="width: 130px;">Tgl Pinjam</th>
                            <th class="border-0" style="width: 150px;">Tgl Kembali</th>
                            <th class="border-0 text-center" style="width: 280px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                        <tr>
                            <td class="align-middle text-center"><strong>{{ $loop->iteration }}</strong></td>
                            <td class="align-middle">
                    <ul>
                        @foreach ($item->detailPeminjaman as $detail)
                            <li>
                                @if ($detail->barang)
                                    {{ $detail->barang->nama_barang }}
                                @else
                                    {{ $detail->nama_barang_history }} <span class="text-danger">(Dihapus)</span>
                                @endif
                                ({{ $detail->jumlah_pinjam }})
                            </li>
                        @endforeach
                    </ul>
                </td>
                            <td class="align-middle"><i class="bi bi-person-circle me-1"></i><strong>{{ $item->user->name }}</strong></td>
                            <td class="align-middle text-center"><span class="badge bg-info">{{ $item->detailPeminjaman->sum('jumlah_pinjam') }}</span></td>
                            <td class="align-middle"><small>{{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d-m-Y') }}</small></td>
                            <td class="align-middle">
                                @if ($item->tanggal_pengembalian)
                                    <small>{{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d-m-Y') }}</small>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i>Belum Kembali</span>
                                @endif
                            </td>
                            <td class="align-middle text-center">
                                @if (Auth::user()->hasRole('admin-peminjaman') || Auth::id() === $item->user_id)
                                    <a href="{{ route('cetak.surat', $item->id) }}" class="btn btn-sm btn-primary" target="_blank" style="min-width: 150px;">
                                        <i class="bi bi-printer me-1"></i>Cetak Surat
                                    </a>
                                @endif
                                
                                @role('admin-peminjaman')
                                    @if (!$item->tanggal_pengembalian)
                                        <form action="{{ route('peminjaman.confirmReturn', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" style="min-width: 150px;">
                                                <i class="bi bi-check-circle me-1"></i>Konfirmasi Kembali
                                            </button>
                                        </form>
                                    @endif
                                @endrole
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Tidak ada data peminjaman untuk periode ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if($peminjaman->hasPages())
    <div class="mt-4 d-flex justify-content-between align-items-center">
        <div class="text-muted">
            Menampilkan {{ $peminjaman->firstItem() }} - {{ $peminjaman->lastItem() }} dari {{ $peminjaman->total() }} data peminjaman
        </div>
        <div>
            {{ $peminjaman->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

