@extends('layouts.service')
@section('title', 'Admin - Daftar Service')

@section('content')
<div class="container-fluid">
  <style>
    .table-responsive {
      overflow: visible !important;
    }
    @media (max-width: 768px) {
      .table-responsive {
        overflow-x: auto;
        overflow-y: visible;
      }
    }
  </style>
  
  {{-- Header Section --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-1 fw-bold text-success"><i class="bi bi-gear-fill me-2"></i>Admin - Daftar Laporan Perbaikan</h1>
      <p class="text-muted mb-0">Kelola semua laporan perbaikan barang</p>
    </div>
    <a href="{{ route('service.admin.create') }}" class="btn btn-success" style="min-width: 180px;">
      <i class="bi bi-plus-circle me-1"></i>Tambah Laporan
    </a>
  </div>

  {{-- Search Card --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <form method="GET" action="{{ route('service.admin.index') }}">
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
              <th class="border-0">Mulai Perbaikan</th>
              <th class="border-0">Selesai Perbaikan</th>
              <th class="border-0 text-center" style="width: 140px;">Aksi</th>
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
                <td class="align-middle"><small>{{ $service->started_at?->format('d M Y, H:i') ?? '-' }}</small></td>
                <td class="align-middle"><small>{{ $service->finished_at?->format('d M Y, H:i') ?? '-' }}</small></td>
                <td class="align-middle text-center">
                  <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" data-bs-boundary="window" aria-expanded="false" style="min-width: 110px;">
                      <i class="bi bi-three-dots me-1"></i>Aksi
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                  <li>
                    <a class="dropdown-item" href="{{ route('service.admin.show', $service) }}">
                      <i class="bi bi-eye"></i> Detail
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{ route('service.admin.edit', $service) }}">
                      <i class="bi bi-pencil"></i> Edit
                    </a>
                  </li>
                  @if($service->status === 'repairing')
                    <li><hr class="dropdown-divider"></li>
                    <li>
                      <a class="dropdown-item text-success" href="#" data-bs-toggle="modal" data-bs-target="#confirmModal{{ $service->id }}">
                        <i class="bi bi-check-circle"></i> Konfirmasi Selesai
                      </a>
                    </li>
                  @endif
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $service->id }}">
                      <i class="bi bi-trash"></i> Hapus
                    </a>
                  </li>
                </ul>
              </div>
            </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                  Tidak ada data laporan perbaikan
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

  {{-- Modal Konfirmasi --}}
  @foreach($services as $service)
    @if($service->status === 'repairing')
      <div class="modal fade" id="confirmModal{{ $service->id }}" tabindex="-1" aria-labelledby="confirmModalLabel{{ $service->id }}" aria-hidden="true">
        <div class="modal-dialog">
          {{-- PERBAIKAN: Menggunakan nama rute 'service.admin.confirmRepair' --}}
          <form class="modal-content" method="POST" action="{{ route('service.admin.confirmRepair', $service) }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title" id="confirmModalLabel{{ $service->id }}">Konfirmasi Perbaikan - {{ $service->item_name }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Deskripsi Perbaikan (Opsional)</label>
                <textarea name="description_repair" class="form-control" rows="3"></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Foto Setelah Diperbaiki (Opsional)</label>
                <input type="file" name="repaired_photo" class="form-control">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width: 140px;">Batal</button>
              <button class="btn btn-success" type="submit" style="min-width: 140px;">Konfirmasi Selesai</button>
            </div>
          </form>
        </div>
      </div>
    @endif
  @endforeach

  {{-- Modal Delete --}}
  @foreach($services as $service)
    <div class="modal fade" id="deleteModal{{ $service->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $service->id }}" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="deleteModalLabel{{ $service->id }}">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Laporan
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-3">
              <i class="bi bi-trash text-danger" style="font-size: 3rem;"></i>
            </div>
            <p class="text-center mb-2"><strong>Apakah Anda yakin ingin menghapus laporan ini?</strong></p>
            <div class="alert alert-warning mb-0">
              <small>
                <i class="bi bi-info-circle me-1"></i>
                <strong>Detail Laporan:</strong><br>
                • Barang: {{ $service->item_name }}<br>
                • No. Registrasi: {{ $service->registration_number }}<br>
                • Status: {{ $service->status === 'repairing' ? 'Sedang diperbaiki' : 'Telah diperbaiki' }}
              </small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width: 100px;">
              <i class="bi bi-x-circle me-1"></i>Batal
            </button>
            <form method="POST" action="{{ route('service.admin.destroy', $service) }}" class="d-inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger" style="min-width: 100px;">
                <i class="bi bi-trash me-1"></i>Hapus
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  @endforeach
@endsection

