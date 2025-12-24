@extends('layouts.service')
@section('title', 'Cek Status Service')

@section('content')
<div class="container-fluid">
  {{-- Header Section --}}
  <div class="mb-4">
    <h1 class="h3 mb-2 fw-bold text-success"><i class="bi bi-tools me-2"></i>Daftar Status Perbaikan Barang</h1>
    <p class="text-muted mb-0">Lacak progres perbaikan barang Anda dengan mencari nama, atau nomor registrasi</p>
  </div>

  {{-- Search Card --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <form method="GET" action="{{ route('service.public.index') }}">
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-search text-muted"></i>
          </span>
          <input name="q" value="{{ request('q') }}" class="form-control border-start-0" placeholder="Cari berdasarkan nama barang atau nomor registrasi...">
          <button class="btn btn-success" style="min-width: 120px;"><i class="bi bi-search me-1"></i>Cari</button>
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
              <th class="border-0">No.</th>
              <th class="border-0">Nama Barang</th>
              <th class="border-0">No. Registrasi</th>
              <th class="border-0">Status</th>
              <th class="border-0">Mulai Dikerjakan</th>
              <th class="border-0 text-center" style="width: 150px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($services as $service)
              <tr>
                <td class="align-middle"><strong>{{ $services->firstItem() + $loop->index }}</strong></td>
                <td class="align-middle"><strong>{{ $service->item_name }}</strong></td>
                <td class="align-middle"><code class="text-muted">{{ $service->registration_number }}</code></td>
                <td class="align-middle">
                  @if($service->status === 'repairing')
                    <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Sedang diperbaiki</span>
                  @else
                    <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Telah diperbaiki</span>
                  @endif
                </td>
                <td class="align-middle">{{ $service->started_at?->format('d M Y') ?? '-' }}</td>
                <td class="align-middle text-center">
                  <a href="{{ route('service.public.show', $service) }}" class="btn btn-sm btn-primary" style="min-width: 110px;">
                    <i class="bi bi-eye me-1"></i>Detail
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">
                  <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                  Tidak ada data perbaikan yang cocok dengan pencarian
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Pagination --}}
  <div class="mt-4">
    {{ $services->withQueryString()->links() }}
  </div>
</div>
@endsection