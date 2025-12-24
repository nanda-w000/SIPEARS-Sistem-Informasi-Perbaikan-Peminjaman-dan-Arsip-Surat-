@extends('layouts.service')
@section('title', 'Detail Status Service')

@section('content')
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0">Detail Perbaikan: {{ $service->item_name }} ({{ $service->registration_number }})</h5>
  </div>
  <div class="card-body">
    <p><strong>Status:</strong>
      @if($service->status === 'repairing')
        <span class="badge bg-warning text-dark">Sedang diperbaiki</span>
      @else
        <span class="badge bg-success">Telah diperbaiki</span>
      @endif
    </p>

    <p><strong>Deskripsi Kerusakan:</strong><br> {!! nl2br(e($service->description_damage)) !!}</p>
    <p><strong>Foto Kerusakan:</strong><br>
      @if($service->damage_photo_path)
        <img src="{{ route('service.photo.view', ['service' => $service->id, 'type' => 'damage']) }}" class="img-fluid rounded" style="max-width:300px; border: 1px solid #dee2e6;" alt="Foto Kerusakan">
      @else
        -
      @endif
    </p>

    <hr>

    @if($service->status === 'repaired')
      <p><strong>Deskripsi Perbaikan:</strong><br> {!! nl2br(e($service->description_repair)) !!}</p>
      <p><strong>Foto Setelah Diperbaiki:</strong><br>
        @if($service->repaired_photo_path)
          <img src="{{ route('service.photo.view', ['service' => $service->id, 'type' => 'repaired']) }}" class="img-fluid rounded" style="max-width:300px; border: 1px solid #dee2e6;" alt="Foto Setelah Diperbaiki">
        @else
          -
        @endif
      </p>
    @endif

    <p class="mt-3"><strong>Mulai Dikerjakan:</strong> {{ $service->started_at?->format('d M Y, H:i') }} | <strong>Selesai:</strong> {{ $service->finished_at?->format('d M Y, H:i') ?? '-' }}</p>
  
    <a href="{{ route('service.public.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar</a>
  </div>
</div>
@endsection