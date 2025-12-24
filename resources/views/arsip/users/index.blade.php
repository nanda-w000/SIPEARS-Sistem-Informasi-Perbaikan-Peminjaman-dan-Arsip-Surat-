@extends('layouts.arsip')

@section('title', 'Pengguna')

@section('content')
<div class="container-fluid py-4" style="max-width: 1200px;">
  <!-- Header Section -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h1 class="h3 mb-1 fw-bold">
            <i class="bi bi-people me-2"></i>Pengguna
          </h1>
          <p class="text-muted mb-0">Kelola pengguna sistem beserta hak aksesnya</p>
        </div>
        @hasrole('admin-arsip')
          <a href="{{ route('arsip.users.create') }}" class="btn btn-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle me-1" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
              <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
            </svg>
            Tambah Pengguna
          </a>
        @endhasrole
      </div>
    </div>
  </div>

  <!-- Alert Messages -->
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill me-2" viewBox="0 0 16 16">
        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
      </svg>
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle-fill me-2" viewBox="0 0 16 16">
        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4m.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2"/>
      </svg>
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-circle-fill me-2" viewBox="0 0 16 16">
        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2"/>
      </svg>
      {{ session('info') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <!-- Statistics Cards -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                  <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                </svg>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-0 text-muted small">Total Pengguna</h6>
              <h3 class="mb-0 fw-bold">{{ $users->total() }}</h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Users Table -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3">
      <h5 class="mb-0 fw-semibold">Daftar Pengguna</h5>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="px-4 py-3">Pengguna</th>
            <th class="py-3">NRP/NIP</th>
            <th class="py-3">Satuan Kerja</th>
            <th class="py-3">Peran</th>
            <th class="py-3 text-center" style="width: 180px;">Tindakan</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $u)
          <tr>
            <td class="px-4 py-3">
              <div class="d-flex align-items-center">
                <div class="rounded-circle overflow-hidden" style="width: 48px; height: 48px; background-color: #e9ecef;">
                  <img src="{{ $u->profile_photo_url }}" alt="{{ $u->name }}" class="w-100 h-100" style="object-fit: cover;">
                </div>
                <div class="ms-3">
                  <div class="fw-semibold">{{ $u->name }}</div>
                   @if(Auth::id() === $u->id)
                    <small class="text-muted">Administrator Utama</small>
                  @endif
                </div>
              </div>
            </td>
            <td class="py-3">
              <span class="text-muted">{{ $u->nrp ?? '-' }}</span>
            </td>
            <td class="py-3">
              <span class="text-muted">{{ $u->workUnit?->name ?? 'Tidak ada Satuan Kerja' }}</span>
            </td>
            <td class="py-3">
              @if($u->hasRole('admin-arsip'))
                <span class="badge bg-success">Admin</span>
              @else
                <span class="badge bg-secondary">Pengguna</span>
              @endif
            </td>
            <td class="py-3 text-center">
              @role('admin-arsip')
                <div class="d-inline-flex align-items-center gap-1">
                  <a href="{{ route('arsip.users.edit', $u) }}" class="btn btn-sm btn-outline-primary" title="Edit Pengguna">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                      <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                    </svg>
                  </a>
                  
                  @if(Auth::id() !== $u->id)
                  <div class="dropdown">
                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                      <span class="visually-hidden">Menu tindakan</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $u->id }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-trash me-2" viewBox="0 0 16 16">
                          <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                          <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                        </svg>
                        Hapus Pengguna
                      </a>
                    </li>
                    </ul>
                  </div>
                  @endif
                </div>
              @else
                <span class="text-muted small">Hanya dapat melihat</span>
              @endrole
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center py-5">
              <div class="text-muted">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-inbox mb-3 opacity-50" viewBox="0 0 16 16">
                  <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4zm-1.17-.437A1.5 1.5 0 0 1 4.98 3h6.04a1.5 1.5 0 0 1 1.17.563l3.7 4.625a.5.5 0 0 1 .106.374l-.39 3.124A1.5 1.5 0 0 1 14.117 13H1.883a1.5 1.5 0 0 1-1.489-1.314l-.39-3.124a.5.5 0 0 1 .106-.374z"/>
                </svg>
                <p class="mb-0">Tidak ada pengguna</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($users->hasPages())
      <div class="card-footer bg-white border-top py-3">
        <div class="d-flex justify-content-between align-items-center">
          <div class="text-muted small">
            Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }} dari {{ $users->total() }} pengguna
          </div>
          <div>
            {{ $users->links() }}
          </div>
        </div>
      </div>
    @endif
  </div>
</div>

{{-- Modals --}}
@foreach($users as $u)
  @if(Auth::id() !== $u->id)
    {{-- Modal Promote --}}
    @if($u->hasRole('user-arsip'))
    <div class="modal fade" id="promoteModal{{ $u->id }}" tabindex="-1" aria-labelledby="promoteModalLabel{{ $u->id }}" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="promoteModalLabel{{ $u->id }}">
              <i class="bi bi-arrow-up-circle me-2"></i>Konfirmasi Promote User
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-3">
              <i class="bi bi-arrow-up-circle text-success" style="font-size: 3rem;"></i>
            </div>
            <p class="text-center mb-2"><strong>Promote user ini menjadi Co-Admin?</strong></p>
            <div class="alert alert-info mb-0">
              <small>
                <i class="bi bi-info-circle me-1"></i>
                <strong>Detail User:</strong><br>
                • Nama: {{ $u->name }}<br>
                • NRP: {{ $u->nrp }}<br>
                • Role Saat Ini: User<br>
                • Role Baru: <strong>Co-Admin Arsip</strong>
              </small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width: 100px;">
              <i class="bi bi-x-circle me-1"></i>Batal
            </button>
            <button type="button" class="btn btn-success" data-bs-dismiss="modal" style="min-width: 100px;">
              <i class="bi bi-arrow-up-circle me-1"></i>Promote
            </button>
          </div>
        </div>
      </div>
    </div>
    @endif

    {{-- Modal Demote --}}
    @if($u->hasRole('co-admin-arsip'))
    <div class="modal fade" id="demoteModal{{ $u->id }}" tabindex="-1" aria-labelledby="demoteModalLabel{{ $u->id }}" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title" id="demoteModalLabel{{ $u->id }}">
              <i class="bi bi-arrow-down-circle me-2"></i>Konfirmasi Demote Co-Admin
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-3">
              <i class="bi bi-arrow-down-circle text-warning" style="font-size: 3rem;"></i>
            </div>
            <p class="text-center mb-2"><strong>Demote co-admin ini menjadi User biasa?</strong></p>
            <div class="alert alert-info mb-0">
              <small>
                <i class="bi bi-info-circle me-1"></i>
                <strong>Detail User:</strong><br>
                • Nama: {{ $u->name }}<br>
                • NRP: {{ $u->nrp }}<br>
                • Role Saat Ini: <strong>Co-Admin Arsip</strong><br>
                • Role Baru: User
              </small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width: 100px;">
              <i class="bi bi-x-circle me-1"></i>Batal
            </button>
            <button type="button" class="btn btn-warning" data-bs-dismiss="modal" style="min-width: 100px;">
              <i class="bi bi-arrow-down-circle me-1"></i>Demote
            </button>
          </div>
        </div>
      </div>
    </div>
    @endif

    {{-- Modal Delete --}}
    <div class="modal fade" id="deleteUserModal{{ $u->id }}" tabindex="-1" aria-labelledby="deleteUserModalLabel{{ $u->id }}" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="deleteUserModalLabel{{ $u->id }}">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus User
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-3">
              <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
            </div>
            <p class="text-center mb-2"><strong>Hapus user ini dari sistem?</strong></p>
            <div class="alert alert-danger mb-3">
              <small>
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                <strong>PERINGATAN:</strong><br>
                Tindakan ini akan <strong>menghapus permanen</strong> user dari sistem.<br>
                <strong>Data tidak dapat dikembalikan!</strong>
              </small>
            </div>
            <div class="alert alert-info mb-0">
              <small>
                <i class="bi bi-info-circle me-1"></i>
                <strong>Detail User:</strong><br>
                • Nama: {{ $u->name }}<br>
                • NRP/NIP: {{ $u->nrp }}<br>
                • Satuan Kerja: {{ $u->workUnit?->name ?? 'Tidak ada Satuan Kerja' }}
              </small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width: 100px;">
              <i class="bi bi-x-circle me-1"></i>Batal
            </button>
            <form action="{{ route('arsip.users.destroy', $u) }}" method="POST" class="d-inline">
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
  @endif
@endforeach

@endsection

@push('styles')
<style>
  /* Pastikan dropdown tidak terpotong container tabel/card */
  .card, .table-responsive { overflow: visible !important; }
  .dropdown-menu { z-index: 1060; }
  /* Perbaiki posisi dalam table row */
</style>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function(){
    if (window.bootstrap) {
      document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(function(el){
        try {
          const inst = bootstrap.Dropdown.getOrCreateInstance(el, { autoClose: 'outside' });
          el.addEventListener('click', function(e){ e.preventDefault(); inst.toggle(); });
        } catch(e) {}
      });
    }
  });
  </script>
@endpush
