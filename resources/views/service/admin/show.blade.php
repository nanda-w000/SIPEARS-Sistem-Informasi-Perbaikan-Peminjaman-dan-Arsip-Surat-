@extends('layouts.service')
@section('title','Detail Barang')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">{{ $service->item_name }} ({{ $service->registration_number }})</h5>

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
        <img src="{{ route('service.photo.view', ['service' => $service->id, 'type' => 'damage']) }}" class="img-fluid" style="max-width:300px">
      @else
        -
      @endif
    </p>

    <hr>

    <p><strong>Deskripsi Perbaikan:</strong><br> {!! nl2br(e($service->description_repair)) !!}</p>
    <p><strong>Foto Setelah Diperbaiki:</strong><br>
      @if($service->repaired_photo_path)
        <img src="{{ route('service.photo.view', ['service' => $service->id, 'type' => 'repaired']) }}" class="img-fluid" style="max-width:300px">
      @else
        -
      @endif
    </p>

    <p><strong>Mulai:</strong> {{ $service->started_at?->format('Y-m-d H:i') }} | <strong>Selesai:</strong> {{ $service->finished_at?->format('Y-m-d H:i') ?? '-' }}</p>
  </div>
</div>
@endsection
