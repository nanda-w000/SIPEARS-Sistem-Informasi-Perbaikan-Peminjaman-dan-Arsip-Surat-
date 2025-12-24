@extends('layouts.arsip')

@section('title', 'Satuan Kerja')

@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-2">
    <div>
      <h1 class="h3 mb-1 fw-bold">Daftar Satuan Kerja</h1>
      <p class="mb-0 text-muted">Kelola daftar nama Satuan Kerja untuk pengguna dan surat.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('arsip.users.create') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
      </a>
      <a href="{{ route('arsip.work-units.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Tambah Satuan Kerja
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width: 10%;">#</th>
              <th>Nama Satuan Kerja</th>
              <th style="width: 18%;" class="text-center">Jumlah User</th>
              <th style="width: 15%;" class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($workUnits as $index => $workUnit)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td class="fw-semibold">{{ $workUnit->name }}</td>
                <td class="text-center">
                  <span class="badge bg-secondary">{{ $workUnit->users()->count() }}</span>
                </td>
                <td class="text-end">
                  <a href="{{ route('arsip.work-units.edit', $workUnit) }}" class="btn btn-sm btn-outline-success me-2">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <form action="{{ route('arsip.work-units.destroy', $workUnit) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus Satuan Kerja ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center py-4 text-muted">
                  Belum ada Satuan Kerja yang terdaftar.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  html, body {
    overflow-x: hidden;
  }
</style>
@endpush
