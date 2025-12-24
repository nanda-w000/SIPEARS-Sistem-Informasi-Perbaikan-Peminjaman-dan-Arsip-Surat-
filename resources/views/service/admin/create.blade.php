@extends('layouts.service')
@section('title', 'Tambah Barang')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Tambah Barang ke Daftar Sedang Diperbaiki</h5>

    <form method="POST" action="{{ route('service.admin.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input name="item_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nomor Registrasi</label>
        <input name="registration_number" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi Kerusakan</label>
        <textarea name="description_damage" class="form-control"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Foto Kerusakan</label>
        <input type="file" name="damage_photo" class="form-control">
      </div>

      <button class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>
@endsection
