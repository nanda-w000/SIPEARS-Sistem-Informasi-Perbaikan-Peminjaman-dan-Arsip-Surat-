@extends('layouts.arsip')

@section('title', 'Edit Satuan Kerja')

@section('content')
<div class="container py-4" style="max-width: 640px;">
  <div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Edit Satuan Kerja</h1>
    <p class="text-muted mb-0">Perbarui nama untuk Satuan Kerja ini.</p>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <form action="{{ route('arsip.work-units.update', $workUnit) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
          <label class="form-label fw-semibold">Nama Satuan Kerja <span class="text-danger">*</span></label>
          <input 
            type="text" 
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $workUnit->name) }}"
            maxlength="255"
            required
          >
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="d-flex justify-content-between">
          <a href="{{ route('arsip.work-units.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
