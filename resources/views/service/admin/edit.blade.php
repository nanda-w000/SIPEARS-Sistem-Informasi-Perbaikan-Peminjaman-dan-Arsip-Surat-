@extends('layouts.service')
@section('title', 'Edit Barang')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Barang</h5>

    <form method="POST" action="{{ route('service.admin.update', $service) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input name="item_name" class="form-control" value="{{ old('item_name', $service->item_name) }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Nomor Registrasi</label>
        <input name="registration_number" class="form-control" value="{{ old('registration_number', $service->registration_number) }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi Kerusakan</label>
        <textarea name="description_damage" class="form-control">{{ old('description_damage', $service->description_damage) }}</textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Foto Kerusakan (opsional)</label>
        <input type="file" name="damage_photo" class="form-control">
        @if($service->damage_photo_path)
          <p class="mt-2">Foto saat ini: <a href="{{ route('service.photo.view', ['service' => $service->id, 'type' => 'damage']) }}" target="_blank">Lihat</a></p>
        @endif
      </div>

      <button class="btn btn-primary">Simpan Perubahan</button>
    </form>
  </div>
</div>
@endsection
