@extends('layouts.arsip')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="container py-4" style="max-width: 800px;">
  <!-- Header Section -->
  <div class="mb-4">
    <div class="d-flex align-items-center mb-2">
      <a href="{{ route('arsip.users.index') }}" class="btn btn-secondary me-3" style="min-width: 120px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
        </svg>
        Kembali
      </a>
      <div>
        <h1 class="h2 mb-1 fw-bold">Tambah Pengguna</h1>
        <p class="text-muted mb-0" style="font-size: 1.05rem;">Tambahkan pengguna baru ke dalam sistem</p>
      </div>
    </div>
  </div>

  <!-- Form Card -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3">
      <h5 class="mb-0 fw-semibold" style="font-size: 1.15rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person-fill-add me-2" viewBox="0 0 16 16">
          <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
          <path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
        </svg>
        Informasi Pengguna
      </h5>
    </div>
    <div class="card-body p-4">
      @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-triangle-fill me-2" viewBox="0 0 16 16">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
          </svg>
          <strong>Perbaiki kesalahan berikut:</strong>
          <ul class="mb-0 mt-2">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      <form method="POST" action="{{ route('arsip.users.store') }}" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
          <div class="col-12">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <i class="bi bi-image me-1"></i>
              Foto Profil
            </label>
            <div class="d-flex align-items-center gap-3 flex-wrap">
              <img src="{{ asset('images/default-avatar.svg') }}" alt="Preview Foto Profil" id="createProfilePhotoPreview" data-default-src="{{ asset('images/default-avatar.svg') }}" class="rounded-circle border" style="width: 96px; height: 96px; object-fit: cover;">
              <div class="flex-grow-1">
                <input type="file" name="profile_photo" id="createProfilePhotoInput" class="form-control @error('profile_photo') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp">
                @error('profile_photo')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format yang didukung: JPG, PNG, WebP (maks. 10 MB)</small>
              </div>
            </div>
          </div>

          <div class="col-md-12">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person me-1" viewBox="0 0 16 16">
                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
              </svg>
              Nama Lengkap <span class="text-danger">*</span>
            </label>
            <input 
              type="text" 
              name="name" 
              class="form-control @error('name') is-invalid @enderror" 
              value="{{ old('name') }}" 
              placeholder="Masukkan nama lengkap pengguna"
              required
              autofocus
            >
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Nama yang akan ditampilkan di sistem</small>
          </div>

          <div class="col-md-12">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-building me-1" viewBox="0 0 16 16">
                <path d="M6.5.5v2h-2v-2h2zm3 0v2h-2v-2h2zm3 0v2h-2v-2h2z"/>
                <path d="M1 14V1.5A1.5 1.5 0 0 1 2.5 0h11A1.5 1.5 0 0 1 15 1.5V14H1zm1-1h12V1.5a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0-.5.5V13z"/>
                <path d="M3 6h2v2H3V6zm0 3h2v2H3V9zm4-3h2v2H7V6zm0 3h2v2H7V9zm4-3h2v2h-2V6zm0 3h2v2h-2V9z"/>
              </svg>
              Satuan Kerja <span class="text-danger">*</span>
            </label>
            <div class="d-flex gap-2">
              <input type="hidden" name="work_unit_mode" id="createWorkUnitMode" value="{{ old('work_unit_mode', 'regular') }}">
              <select 
                name="work_unit_id" 
                id="createWorkUnitSelect"
                class="form-select @error('work_unit_id') is-invalid @enderror" 
                required
                data-admin-value="{{ $adminNoWorkUnitValue }}"
              >
                <option value="" disabled {{ old('work_unit_mode', 'regular') === 'regular' && !old('work_unit_id') ? 'selected' : '' }}>Pilih Satuan Kerja</option>
                <option value="{{ $adminNoWorkUnitValue }}" {{ old('work_unit_mode') === 'admin' ? 'selected' : '' }}>Tidak terikat (khusus Admin Arsip)</option>
                @foreach($workUnits as $wu)
                  <option value="{{ $wu->id }}" {{ old('work_unit_id') == $wu->id ? 'selected' : '' }}>
                    {{ $wu->name }}
                  </option>
                @endforeach
              </select>
              <a href="{{ route('arsip.work-units.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-gear"></i>
              </a>
            </div>
            @error('work_unit_id')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <small class="text-muted">Pilih Satuan Kerja pengguna atau pilih opsi khusus admin bila tidak terikat satker.</small>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-card-heading me-1" viewBox="0 0 16 16">
                <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2z"/>
                <path d="M3 8.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5m0-5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"/>
              </svg>
              NRP/NIP <span class="text-danger">*</span>
            </label>
            <input 
              type="text" 
              name="nrp" 
              inputmode="numeric" 
              pattern="\d*" 
              class="form-control @error('nrp') is-invalid @enderror" 
              value="{{ old('nrp') }}" 
              placeholder="Masukkan NRP atau NIP"
              maxlength="25"
              required
            >
            @error('nrp')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Hanya angka</small>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-key me-1" viewBox="0 0 16 16">
                <path d="M0 8a4 4 0 0 1 7.465-2H14a.5.5 0 0 1 .354.146l1.5 1.5a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0L13 9.207l-.646.647a.5.5 0 0 1-.708 0L11 9.207l-.646.647a.5.5 0 0 1-.708 0L9 9.207l-.646.647A.5.5 0 0 1 8 10h-.535A4 4 0 0 1 0 8m4-3a3 3 0 1 0 2.712 4.285A.5.5 0 0 1 7.163 9h.63l.853-.854a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.793-.793-1-1h-6.63a.5.5 0 0 1-.451-.285A3 3 0 0 0 4 5"/>
                <path d="M4 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
              </svg>
              Password <span class="text-danger">*</span>
            </label>
            <div class="input-group password-field-group">
              <input 
                type="password" 
                name="password"
                id="createPasswordInput"
                class="form-control @error('password') is-invalid @enderror" 
                placeholder="Masukkan kata sandi"
                required
              >
              <button
                type="button"
                class="btn btn-outline-secondary toggle-password"
                data-target="#createPasswordInput"
                aria-label="Tampilkan kata sandi"
              >
                <i class="bi bi-eye"></i>
              </button>
            </div>
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Minimal 6 karakter</small>
          </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
          <a href="{{ route('arsip.users.index') }}" class="btn btn-secondary" style="min-width: 140px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle me-1" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
              <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
            </svg>
            Batal
          </a>
          <button class="btn btn-success" type="submit" style="min-width: 140px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle me-1" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
              <path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/>
            </svg>
            Simpan Pengguna
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('createProfilePhotoInput');
  const preview = document.getElementById('createProfilePhotoPreview');
  if (input && preview) {
    input.addEventListener('change', function (event) {
      const file = event.target.files && event.target.files[0];
      if (!file) {
        preview.src = preview.dataset.defaultSrc;
        return;
      }

      const reader = new FileReader();
      reader.onload = function (e) {
        preview.src = e.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  document.querySelectorAll('.toggle-password').forEach(function (button) {
    button.addEventListener('click', function () {
      const targetSelector = this.getAttribute('data-target');
      const targetInput = document.querySelector(targetSelector);
      if (!targetInput) return;

      const isHidden = targetInput.getAttribute('type') === 'password';
      targetInput.setAttribute('type', isHidden ? 'text' : 'password');

      const icon = this.querySelector('i');
      if (icon) {
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
      }

      this.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  });

  const workUnitSelect = document.getElementById('createWorkUnitSelect');
  const workUnitMode = document.getElementById('createWorkUnitMode');
  if (workUnitSelect && workUnitMode) {
    const adminValue = workUnitSelect.dataset.adminValue;
    const updateMode = () => {
      workUnitMode.value = workUnitSelect.value === adminValue ? 'admin' : 'regular';
    };
    workUnitSelect.addEventListener('change', updateMode);
    updateMode();
  }
});
</script>
@endpush
