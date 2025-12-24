@extends('layouts.arsip')

@section('title', 'Edit User')

@section('content')
<div class="container py-4" style="max-width: 800px;">
  <!-- Header Section -->
  <div class="mb-4">
    <div class="d-flex align-items-center mb-2">
      <a href="{{ route('arsip.users.index') }}" class="btn btn-secondary me-3" style="min-width: 120px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
        </svg>
        Back
      </a>
      <div>
        <h1 class="h2 mb-1 fw-bold">Edit User</h1>
        <p class="text-muted mb-0" style="font-size: 1.05rem;">Update user information</p>
      </div>
    </div>
  </div>

  <!-- Form Card -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3">
      <div class="d-flex align-items-center">
        <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
          <span class="fw-bold text-secondary">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
        </div>
        <div>
          <h5 class="mb-0 fw-semibold" style="font-size: 1.15rem;">{{ $user->name }}</h5>
          <small class="text-muted">{{ $user->nrp ?? 'No NRP/NIP' }} • 
            @if($user->role === 'admin')
              <span class="badge bg-success">Admin</span>
            @elseif($user->role === 'co-admin')
              <span class="badge bg-info">Co-Admin</span>
            @else
              <span class="badge bg-secondary">User</span>
            @endif
          </small>
        </div>
      </div>
    </div>
    <div class="card-body p-4">
      @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-triangle-fill me-2" viewBox="0 0 16 16">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
          </svg>
          <strong>Please fix the following errors:</strong>
          <ul class="mb-0 mt-2">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      <form method="POST" action="{{ route('arsip.users.update', $user) }}" class="needs-validation" novalidate enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
          <div class="col-12">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <i class="bi bi-image me-1"></i>
              Foto Profil
            </label>
            <div class="d-flex align-items-center gap-3 flex-wrap">
              <img src="{{ $user->profile_photo_url }}" alt="Preview Foto Profil" id="editProfilePhotoPreview" data-current-src="{{ $user->profile_photo_url }}" class="rounded-circle border" style="width: 96px; height: 96px; object-fit: cover;">
              <div class="flex-grow-1">
                <input type="file" name="profile_photo" id="editProfilePhotoInput" class="form-control @error('profile_photo') is-invalid @enderror" accept="image/png,image/jpeg,image/jpg,image/webp">
                @error('profile_photo')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Kosongkan bila tidak ingin mengubah • JPG, PNG, WebP (maks. 2 MB)</small>
              </div>
            </div>
          </div>

          <div class="col-md-12">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person me-1" viewBox="0 0 16 16">
                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
              </svg>
              Full Name <span class="text-danger">*</span>
            </label>
            <input 
              type="text" 
              name="name" 
              class="form-control @error('name') is-invalid @enderror" 
              value="{{ old('name', $user->name) }}" 
              placeholder="Enter user's full name"
              required
              autofocus
            >
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">The user's display name in the system</small>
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
              value="{{ old('nrp', $user->nrp) }}" 
              placeholder="Enter NRP or NIP"
              maxlength="25"
              required
            >
            @error('nrp')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Numbers only</small>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-building me-1" viewBox="0 0 16 16">
                <path d="M6.5.5v2h-2v-2h2zm3 0v2h-2v-2h2zm-6 0v2h-2v-2h2z"/>
                <path d="M1 14V1.5A1.5 1.5 0 0 1 2.5 0h11A1.5 1.5 0 0 1 15 1.5V14H1zm1-1h12V1.5a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0-.5.5V13z"/>
                <path d="M3 6h2v2H3V6zm0 3h2v2H3V9zm4-3h2v2H7V6zm0 3h2v2H7V9zm4-3h2v2h-2V6zm0 3h2v2h-2V9z"/>
              </svg>
              Satuan Kerja <span class="text-danger">*</span>
            </label>
            <div class="d-flex gap-2">
              <input type="hidden" name="work_unit_mode" id="editWorkUnitMode" value="{{ old('work_unit_mode', $user->work_unit_id ? 'regular' : 'admin') }}">
              <select
                name="work_unit_id"
                id="editWorkUnitSelect"
                class="form-select @error('work_unit_id') is-invalid @enderror"
                required
                data-admin-value="{{ $adminNoWorkUnitValue }}"
              >
                <option value="" disabled {{ old('work_unit_mode', $user->work_unit_id ? 'regular' : 'admin') === 'regular' && !old('work_unit_id', $user->work_unit_id) ? 'selected' : '' }}>Pilih Satuan Kerja</option>
                <option value="{{ $adminNoWorkUnitValue }}" {{ old('work_unit_mode', $user->work_unit_id ? 'regular' : 'admin') === 'admin' ? 'selected' : '' }}>Tidak terikat (khusus Admin Arsip)</option>
                @foreach($workUnits as $wu)
                  <option value="{{ $wu->id }}" {{ (int) old('work_unit_id', $user->work_unit_id) === $wu->id ? 'selected' : '' }}>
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
            <small class="text-muted">Pilih Satuan Kerja atau opsi khusus admin bila akun tidak terikat satker.</small>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold" style="font-size: 1rem;">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-key me-1" viewBox="0 0 16 16">
                <path d="M8 1a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2V3a2 2 0 1 1 4 0V1zm3 3v4a2 2 0 0 1-2 2V5a2 2 0 0 1 2-2z"/>
                <path d="M8 11l-.466 1.107L7.702 11H9v-.887L8.07 9h1.932L8 10.07V11z"/>
                <path d="M4 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
              </svg>
              Password
            </label>
            <div class="input-group password-field-group">
              <input 
                type="password" 
                name="password" 
                id="editPasswordInput"
                class="form-control @error('password') is-invalid @enderror" 
                placeholder="Enter new password"
              >
              <button
                type="button"
                class="btn btn-outline-secondary toggle-password"
                data-target="#editPasswordInput"
                aria-label="Show password"
              >
                <i class="bi bi-eye"></i>
              </button>
            </div>
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">Leave blank to keep current password • Minimum 6 characters</small>
          </div>

          <div class="col-12">
            <div class="alert alert-warning d-flex align-items-start" role="alert">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2" viewBox="0 0 16 16">
                <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
              </svg>
              <div>
                <strong>Important:</strong> Only basic information can be updated here. To change user roles, use the Promote/Demote actions from the users list.
              </div>
            </div>
          </div>
        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
          <a href="{{ route('arsip.users.index') }}" class="btn btn-secondary" style="min-width: 140px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle me-1" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
              <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
            </svg>
            Cancel
          </a>
          <button class="btn btn-primary" type="submit" style="min-width: 140px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-save me-1" viewBox="0 0 16 16">
              <path d="M2 1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H9.5a1 1 0 0 0-1 1v7.293l2.646-2.647a.5.5 0 0 1 .708.708l-3.5 3.5a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L7.5 9.293V2a2 2 0 0 1 2-2H14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h2.5a.5.5 0 0 1 0 1z"/>
            </svg>
            Save Changes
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
  const input = document.getElementById('editProfilePhotoInput');
  const preview = document.getElementById('editProfilePhotoPreview');
  if (input && preview) {
    input.addEventListener('change', function (event) {
      const file = event.target.files && event.target.files[0];
      if (!file) {
        preview.src = preview.dataset.currentSrc;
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

      this.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
    });
  });

  const workUnitSelect = document.getElementById('editWorkUnitSelect');
  const workUnitMode = document.getElementById('editWorkUnitMode');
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
