@extends('layouts.arsip')

@section('title', 'Tambah Surat')

@section('content')
<div class="container py-4">
  <div class="row mb-3">
    <div class="col">
      <h1 class="h3 mb-1 fw-bold">
        <i class="bi bi-plus-circle me-2"></i>Tambah Surat
      </h1>
      <p class="text-muted mb-0">Tambahkan surat baru ke dalam sistem arsip</p>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('arsip.mails.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nomor Surat *</label>
            <input type="text" name="number" class="form-control @error('number') is-invalid @enderror" placeholder="001/B/I/2025" value="{{ old('number') }}" required>
            @error('number')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          {{-- Ganti blok input tanggal ini --}}
            <div class="col-md-6">
                <label for="mail_date_display" class="form-label">Tanggal Surat *</label>
                {{-- HAPUS readonly --}}
                <input type="text" id="mail_date_display" name="mail_date_display" class="form-control date-picker @error('mail_date') is-invalid @enderror" value="{{ old('mail_date') ? \Carbon\Carbon::createFromFormat('Y-m-d', old('mail_date'))->format('d/m/Y') : date('d/m/Y') }}" placeholder="dd/mm/yyyy" required>
                {{-- Tetap gunakan name="mail_date" di sini --}}
                <input type="hidden" name="mail_date" id="mail_date_hidden" value="{{ old('mail_date', date('Y-m-d')) }}">
                @error('mail_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
          <div class="col-12">
            <label class="form-label">Judul Surat *</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Masukkan judul surat..." value="{{ old('title') }}" required>
            @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4">
            <label class="form-label">Arsip Surat *</label>
            <select name="direction" class="form-select @error('direction') is-invalid @enderror" required>
              <option value="" disabled {{ old('direction') ? '' : 'selected' }}>Pilih Surat Masuk atau Keluar</option>
              <option value="incoming" {{ old('direction')==='incoming' ? 'selected' : '' }}>Surat Masuk</option>
              <option value="outgoing" {{ old('direction')==='outgoing' ? 'selected' : '' }}>Surat Keluar</option>
            </select>
            @error('direction')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
            {{-- Klasifikasi Surat --}}
            <div class="col-md-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="classification_id" class="form-label mb-0">Klasifikasi Surat (Opsional)</label>
                    @can('arsip manage types') {{-- Hanya Admin yg lihat tombol --}}
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-success btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#addTypeModal"
                                    data-type="classification" data-title="Tambah Klasifikasi Baru"
                                    data-url="{{ route('arsip.mail-classifications.store') }}">
                                <i class="bi bi-plus-lg"></i> Tambah
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#manageTypeModal"
                                    data-type="classification" data-title="Kelola Klasifikasi Surat"
                                    data-list-url="{{ route('arsip.mail-classifications.index') }}"
                                    data-delete-url-base="{{ route('arsip.mail-classifications.destroy', ['mail_classification' => 'PLACEHOLDER']) }}"
                                <i class="bi bi-pencil-square"></i> Kelola
                            </button>
                        </div>
                    @endcan
                </div>
                <select class="form-select @error('classification_id') is-invalid @enderror" id="classification_id" name="classification_id">
                    <option value="" {{ old('classification_id') ? '' : 'selected' }}>— Pilih klasifikasi (tidak pilih = Unclassified) —</option>
                    @foreach($classifications as $classification)
                        @continue(strtolower($classification->code) === 'unclassified' && strtolower($classification->name) === 'unclassified')
                        <option value="{{ $classification->id }}" {{ old('classification_id') == $classification->id ? 'selected' : '' }}>
                            {{ $classification->code }} - {{ $classification->name }}
                        </option>
                    @endforeach
                </select>
                @error('classification_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @hasrole('admin-arsip')
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Kosongkan untuk membuat surat dengan klasifikasi Unclassified. Surat unclassified hanya bisa dilihat oleh Admin.
                    </small>
                @endhasrole
                @hasrole('user-arsip')
                    <small class="form-text text-info d-block mt-1">
                        <i class="bi bi-exclamation-triangle"></i> Anda tidak akan bisa melihat surat unclassified setelah disimpan.
                    </small>
                @endhasrole
            </div>

            {{-- Jenis Surat --}}
            <div class="col-md-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="letter_type_id" class="form-label mb-0">Jenis Surat (Opsional)</label>
                    @can('arsip manage types') {{-- Hanya Admin yg lihat tombol --}}
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-success btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#addTypeModal"
                                    data-type="letter_type" data-title="Tambah Jenis Surat Baru"
                                    data-url="{{ route('arsip.letter-types.store') }}">
                                <i class="bi bi-plus-lg"></i> Tambah
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#manageTypeModal"
                                    data-type="letter_type" data-title="Kelola Jenis Surat"
                                    data-list-url="{{ route('arsip.letter-types.index') }}"
                                    data-delete-url-base="{{ route('arsip.letter-types.destroy', ['letter_type' => 'PLACEHOLDER']) }}"
                                <i class="bi bi-pencil-square"></i> Kelola
                            </button>
                        </div>
                    @endcan
                </div>
                <select class="form-select @error('letter_type_id') is-invalid @enderror" id="letter_type_id" name="letter_type_id">
                    <option value="" {{ old('letter_type_id') ? '' : 'selected' }}>— Pilih jenis surat (tidak pilih = Unclassified) —</option>
                    @foreach($letterTypes as $letterType)
                        <option value="{{ $letterType->id }}" {{ old('letter_type_id') == $letterType->id ? 'selected' : '' }}>
                            {{ $letterType->code }} : {{ $letterType->name }}
                        </option>
                    @endforeach
                </select>
                @error('letter_type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @hasrole('admin-arsip')
                    <small class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Kosongkan untuk membuat surat dengan jenis Unclassified. Surat unclassified hanya bisa dilihat oleh Admin.
                    </small>
                @endhasrole
            </div>

          <div class="col-md-6">
            <label class="form-label">Pengirim (Opsional)</label>
            <input type="text" name="sender" class="form-control @error('sender') is-invalid @enderror" placeholder="Nama pengirim..." value="{{ old('sender') }}">
            @error('sender')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6">
            <label class="form-label">Penerima (Opsional)</label>
            <input type="text" name="recipient" class="form-control @error('recipient') is-invalid @enderror" placeholder="Nama penerima..." value="{{ old('recipient') }}">
            @error('recipient')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-12">
            <label class="form-label">Lampiran Surat <span class="text-danger">*</span></label>
            <input type="file" name="attachments[]" class="form-control @error('attachments') is-invalid @enderror" multiple accept=".pdf,.docx,.doc,.jpg,.jpeg,.png,.xlsx,.xls" required>
            <div class="form-text">Unggah minimal 1 file (maksimal 5 file, 10MB per file). Format: PDF, DOCX, DOC, JPG, JPEG, PNG, XLSX, XLS</div>
            @error('attachments')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @error('attachments.*')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          @hasrole('admin-arsip')
          @php
              $selectedTarget = old('work_unit_target_id');
          @endphp
          <div class="col-12">
            <div class="card border-0 shadow-sm mt-3">
              <div class="card-body">
                <label class="form-label fw-semibold mb-1">Tujuan Satuan Kerja <span class="text-danger">*</span></label>
                <p class="text-muted mb-2 small">Pilih satu Satuan Kerja yang menjadi tujuan surat.</p>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-2" id="targetWorkUnitList">
                  @foreach($workUnits as $workUnit)
                    <div class="col">
                      <div class="form-check border rounded px-3 py-2 h-100 target-work-unit-option" tabindex="0">
                        <input class="form-check-input target-work-unit-radio" type="radio" value="{{ $workUnit->id }}" id="target_wu_{{ $workUnit->id }}" name="work_unit_target_id" {{ (string)$selectedTarget === (string)$workUnit->id ? 'checked' : '' }} required>
                        <label class="form-check-label ms-1" for="target_wu_{{ $workUnit->id }}">
                          <span class="fw-semibold">{{ $workUnit->name }}</span>
                          @if($workUnit->code ?? false)
                            <small class="d-block text-muted">Kode: {{ $workUnit->code }}</small>
                          @endif
                        </label>
                      </div>
                    </div>
                  @endforeach
                </div>
                @error('work_unit_target_id')
                  <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>
          @endhasrole
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <a href="{{ route('arsip.mails.index') }}" class="btn btn-outline-secondary">Batal</a>
          <button type="submit" class="btn btn-success" style="background-color:#198754;border-color:#198754;">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

{{-- ================= MODALS ================= --}}
@can('arsip manage types') {{-- Modal hanya ada jika user bisa mengelola --}}

{{-- 1. Modal Tambah Baru --}}
<div class="modal fade" id="addTypeModal" tabindex="-1" aria-labelledby="addTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addTypeForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addTypeModalLabel">Tambah Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="addTypeError" class="alert alert-danger d-none"></div>
                    <input type="hidden" name="type" id="addTypeInputType">
                    <div class="mb-3">
                        <label for="addTypeCode" class="form-label">Kode *</label>
                        <input type="text" class="form-control" id="addTypeCode" name="code" required maxlength="20">
                    </div>
                    <div class="mb-3">
                        <label for="addTypeName" class="form-label">Nama *</label>
                        <input type="text" class="form-control" id="addTypeName" name="name" required maxlength="255">
                    </div>
                    <div class="mb-3" id="accessLevelGroup" style="display:none;">
                        <label for="addTypeAccessLevel" class="form-label">Hak Akses *</label>
                        <select class="form-select" id="addTypeAccessLevel" name="access_level">
                            <option value="public" selected>Public - Semua user bisa melihat</option>
                            <option value="restricted">Restricted - Hanya Admin & Co-Admin yang bisa melihat</option>
                        </select>
                        <small class="form-text text-muted">
                            <strong>Public:</strong> Semua bisa lihat | <strong>Restricted:</strong> Admin & Co-Admin bisa lihat<br>
                            <em>Catatan: User-arsip bisa input surat apapun, tapi hanya bisa lihat yang Public</em>
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- 2. Modal Kelola (Daftar & Hapus) --}}
<div class="modal fade" id="manageTypeModal" tabindex="-1" aria-labelledby="manageTypeModalLabel" aria-hidden="true" data-bs-backdrop="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="manageTypeModalLabel">Kelola Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="manageTypeLoading" class="text-center">Memuat data...</div>
                <div id="manageTypeError" class="alert alert-danger d-none"></div>
                <ul class="list-group" id="manageTypeList">
                    {{-- Daftar item akan dimuat di sini oleh JavaScript --}}
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endcan
{{-- ================= AKHIR MODALS ================= --}}

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    /* Kurangi opacity backdrop modal agar tidak terlalu gelap */
    .modal-backdrop {
        opacity: 0.3 !important;
        background-color: #000;
    }
    
    /* Pastikan modal tetap di atas backdrop */
    .modal {
        z-index: 1055 !important;
    }
    
    /* Styling untuk pemisah vertikal di list item modal */
    .vr {
        display: inline-block;
        align-self: stretch;
        width: 1px;
        min-height: 1em;
        background-color: currentColor;
        opacity: 0.3;
        /* Margin diatur per element untuk kontrol lebih baik */
    }
    
    /* Hover effect untuk list item */
    .list-group-item:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }
    
    /* Zona tombol hapus dengan border kiri subtle */
    .list-group-item .d-flex > div:last-child {
        padding-left: 4px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOMContentLoaded Fired!');

    // Fungsi helper untuk membersihkan backdrop secara paksa
    function forceRemoveBackdrop() {
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            console.log('Manually removing lingering backdrop (force).');
            backdrop.parentNode.removeChild(backdrop);
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }
    }

    // --- Modal Kelola ---
    const manageModalEl = document.getElementById('manageTypeModal');
    if (manageModalEl && window.bootstrap) {
        // ... (Kode Modal Kelola - TETAP SAMA seperti sebelumnya dengan Debounce) ...
        const manageTypeList = document.getElementById('manageTypeList');
        const manageTypeLoading = document.getElementById('manageTypeLoading');
        const manageTypeError = document.getElementById('manageTypeError');
        let deleteUrlBase = '';
        let currentType = '';
        let lastManageModalShowTime = 0;

        const manageModalShowHandler = function(event) {
            const now = Date.now();
            if (now - lastManageModalShowTime < 100) {
                console.warn('Duplicate manage show.bs.modal event ignored.'); return;
            }
            lastManageModalShowTime = now;
            console.log('Modal Kelola event fired! (STANDARD TRIGGER + DEBOUNCE)');
            const button = event.relatedTarget;
            if (!button) return;
            currentType = button.getAttribute('data-type');
            const title = button.getAttribute('data-title');
            const listUrl = button.getAttribute('data-list-url');
            deleteUrlBase = button.getAttribute('data-delete-url-base');
            document.getElementById('manageTypeModalLabel').textContent = title;
            manageTypeList.innerHTML = '';
            manageTypeError.classList.add('d-none');
            manageTypeLoading.style.display = 'block';

            fetch(listUrl, { method: 'GET', headers: {'X-Requested-With': 'XMLHttpRequest'} })
                .then(response => response.ok ? response.json() : Promise.reject('Gagal fetch data'))
                .then(items => {
                    manageTypeLoading.style.display = 'none';
                     if (items.length === 0) {
                        manageTypeList.innerHTML = '<li class="list-group-item text-center text-muted py-4"><i class="bi bi-inbox mb-2 d-block" style="font-size:1.25rem;"></i>Tidak ada data.</li>';
                        return;
                    }
                     items.forEach(item => {
                         if (
                            currentType === 'classification' &&
                            item.code && item.name &&
                            item.code.toLowerCase() === 'unclassified' &&
                            item.name.toLowerCase() === 'unclassified'
                         ) {
                             return;
                         }
                         let deleteButtonHtml = '';
                         if (!item.is_default) {
                             const deleteUrl = deleteUrlBase.replace('PLACEHOLDER', item.id);
                             deleteButtonHtml = `<button class="btn btn-outline-danger btn-sm btn-delete-item" data-url="${deleteUrl}" data-id="${item.id}" data-name="${item.name}"><i class="bi bi-trash"></i> Hapus</button>`;
                         }
                         const badgeHtml = '';

                         // Tambahkan badge untuk access_level jika tipe adalah classification
                         let accessBadgeHtml = '';
                         if (currentType === 'classification' && item.access_level) {
                             const accessLevelMap = {
                                'public': '<span class="badge bg-success">Public</span>',
                                'restricted': '<span class="badge bg-warning text-dark">Restricted</span>'
                             };
                             accessBadgeHtml = accessLevelMap[item.access_level] || '';
                         }

                         const displayName = currentType === 'classification' ? `${item.code} - ${item.name}` : `${item.code} : ${item.name}`;
                         const helperLabel = currentType === 'classification' ? 'Klasifikasi Surat' : 'Jenis Surat';
                         const avatarText = (item.code || item.name || '?').substring(0, 2).toUpperCase();
                         const li = document.createElement('li');
                         li.className = 'list-group-item py-3';
                         li.dataset.id = item.id;
                         li.innerHTML = `
                             <div class="d-flex align-items-center gap-3">
                                 <div class="rounded-circle bg-light border text-secondary fw-semibold d-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                                     ${avatarText}
                                 </div>
                                 <div class="flex-grow-1">
                                     <div class="fw-semibold">${displayName}</div>
                                     <small class="text-muted">${helperLabel}</small>
                                 </div>
                                 <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end" style="min-width:160px;">
                                     ${badgeHtml}
                                     ${accessBadgeHtml}
                                 </div>
                                 <div>
                                     ${deleteButtonHtml || '<span class="badge text-bg-light">Default</span>'}
                                 </div>
                             </div>
                         `;
                         manageTypeList.appendChild(li);
                     });
                })
                .catch(error => { /* Error Handling Fetch Kelola */
                     console.error('Fetch error:', error); manageTypeLoading.style.display = 'none';
                     manageTypeError.textContent = 'Gagal memuat data.'; manageTypeError.classList.remove('d-none');
                 });
        };
        manageModalEl.removeEventListener('show.bs.modal', manageModalEl._currentHandler);
        manageModalEl.addEventListener('show.bs.modal', manageModalShowHandler);
        manageModalEl._currentHandler = manageModalShowHandler;

        manageTypeList.addEventListener('click', function(e) {
             if (e.target && e.target.classList.contains('btn-delete-item')) { /* ... Kode hapus fetch ... */
                  const deleteButton = e.target; const url = deleteButton.dataset.url; const id = deleteButton.dataset.id; const name = deleteButton.dataset.name; const listItem = deleteButton.closest('li'); const type = currentType;
                  if (confirm(`Yakin ingin menghapus "${name}"?`)) {
                      manageTypeError.classList.add('d-none');
                      fetch(url, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'X-Requested-With': 'XMLHttpRequest' } })
                      .then(response => response.json().then(data => ({ status: response.status, body: data })))
                      .then(({ status, body }) => {
                          if (status >= 200 && status < 300) { /* ... Sukses hapus ... */
                              listItem.remove(); if (type === 'classification') document.querySelector(`#classification_id option[value="${id}"]`)?.remove(); else if (type === 'letter_type') document.querySelector(`#letter_type_id option[value="${id}"]`)?.remove(); alert(body.message || 'Item berhasil dihapus.'); if (manageTypeList.children.length === 0) manageTypeList.innerHTML = '<li class="list-group-item text-muted">Tidak ada data.</li>';
                          } else { throw new Error(body.message || 'Gagal menghapus item.'); }
                      })
                      .catch(error => { /* Error Handling Delete */
                          console.error('Delete error:', error); manageTypeError.textContent = error.message || 'Gagal menghapus item.'; manageTypeError.classList.remove('d-none');
                      });
                  }
             }
        });

        // Cleanup backdrop ganda setelah modal ditutup
        manageModalEl.addEventListener('hidden.bs.modal', function() {
            setTimeout(forceRemoveBackdrop, 100);
        });

    } else { console.warn('#manageTypeModal element not found or Bootstrap not ready.'); }


    // --- Modal Tambah Baru ---
    const addModalEl = document.getElementById('addTypeModal');
    let addModalInstance = null;

    if (addModalEl && window.bootstrap) {
        addModalInstance = new bootstrap.Modal(addModalEl);
        const addForm = document.getElementById('addTypeForm');
        const addTypeCode = document.getElementById('addTypeCode');
        const addTypeName = document.getElementById('addTypeName');
        const addTypeError = document.getElementById('addTypeError');
        const addTypeInputType = document.getElementById('addTypeInputType');

        addModalEl.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const type = button.getAttribute('data-type');
            addTypeInputType.value = type;
            document.getElementById('addTypeModalLabel').textContent = button.getAttribute('data-title');
            addForm.action = button.getAttribute('data-url');
            addTypeCode.value = '';
            addTypeName.value = '';
            addTypeError.classList.add('d-none');
            addTypeError.textContent = '';
            
            // Tampilkan field access_level hanya untuk klasifikasi
            const accessLevelGroup = document.getElementById('accessLevelGroup');
            if (type === 'classification') {
                accessLevelGroup.style.display = 'block';
                document.getElementById('addTypeAccessLevel').required = true;
            } else {
                accessLevelGroup.style.display = 'none';
                document.getElementById('addTypeAccessLevel').required = false;
            }
        });

        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Add Form Submit event triggered!');
            // ... (Kode setup submit, disable tombol) ...
             const url = addForm.action; const formData = new FormData(addForm); const type = addTypeInputType.value; const submitButton = addForm.querySelector('button[type="submit"]'); const originalButtonText = submitButton.innerHTML;
             submitButton.disabled = true; submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...'; addTypeError.classList.add('d-none');


            fetch(url, { /* ... konfig fetch POST ... */
                method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(({ status, body }) => {
                console.log('Processing Add Fetch success, status:', status);
                if (status === 201) { /* Sukses */
                    // ... (Kode append option) ...
                    let newOption = document.createElement('option'); newOption.value = body.id; newOption.selected = true;
                    if (type === 'classification') { newOption.textContent = `${body.code} - ${body.name}`; document.getElementById('classification_id').appendChild(newOption); }
                    else { newOption.textContent = `${body.code} : ${body.name}`; document.getElementById('letter_type_id').appendChild(newOption); }

                    console.log('Attempting to hide Add Modal...');
                    if (addModalInstance) {
                        // Langsung clear form dan reset modal
                        addForm.reset();
                        
                        // Tunggu proses hide selesai sebelum membersihkan backdrop
                        const hiddenHandler = function() {
                            console.log('Add Modal hidden event fired successfully.');
                            // Cleanup backdrop dengan delay kecil untuk pastikan modal benar-benar tertutup
                            setTimeout(() => {
                                forceRemoveBackdrop();
                                // Tampilkan alert setelah modal tertutup
                                alert('Item baru berhasil ditambahkan!');
                            }, 100);
                            addModalEl.removeEventListener('hidden.bs.modal', hiddenHandler);
                        };

                        addModalEl.addEventListener('hidden.bs.modal', hiddenHandler, { once: true });
                        addModalInstance.hide();
                        console.log('Add Modal hide() called.');

                    } else { /* Fallback jika instance hilang */
                        console.warn('addModalInstance is null.');
                        forceRemoveBackdrop();
                        alert('Item baru berhasil ditambahkan!');
                    }

                } else if (status === 422) { /* Validasi Gagal */ throw new Error(Object.values(body.errors).map(err => err.join(', ')).join('\n')); }
                 else { /* Error Lain */ throw new Error(body.message || 'Terjadi kesalahan.'); }
            })
            .catch(error => { /* Error Handling Submit */
                console.error('Submit error caught:', error);
                addTypeError.textContent = error.message;
                addTypeError.classList.remove('d-none');
             })
            .finally(() => { /* Finally Submit */
                console.log('Add Fetch finally block executed.');
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonText;
            });
        });

    } else { console.warn('#addTypeModal element not found or Bootstrap not ready.'); }


    // Inisialisasi Flatpickr untuk input display TANGGAL SURAT
    const mailDateDisplay = document.getElementById('mail_date_display');
    const mailDateHidden = document.getElementById('mail_date_hidden');

    if (mailDateDisplay && mailDateHidden) {
        flatpickr(mailDateDisplay, {
            dateFormat: "d/m/Y", // Format tampilan
            altInput: false, // Tidak perlu input alternatif
            allowInput: true, // Biarkan input (tapi Flatpickr akan format)
            // ** PENTING: onChange event **
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length > 0) {
                    // Format tanggal Y-m-d untuk input hidden
                    const year = selectedDates[0].getFullYear();
                    const month = String(selectedDates[0].getMonth() + 1).padStart(2, '0');
                    const day = String(selectedDates[0].getDate()).padStart(2, '0');
                    mailDateHidden.value = `${year}-${month}-${day}`;
                    console.log('Hidden date updated:', mailDateHidden.value); // Debug log
                } else {
                    mailDateHidden.value = ''; // Kosongkan jika tanggal dihapus
                }
            }
        });
    }

    const targetAllCheckbox = document.getElementById('target_all_work_units');
    const targetCheckboxes = document.querySelectorAll('.target-work-unit-checkbox');
    function syncTargetWorkUnits() {
        if (!targetAllCheckbox) { return; }
        const disabled = targetAllCheckbox.checked;
        targetCheckboxes.forEach(cb => {
            cb.disabled = disabled;
        });
    }
    if (targetAllCheckbox) {
        syncTargetWorkUnits();
        targetAllCheckbox.addEventListener('change', syncTargetWorkUnits);
    }

    document.querySelectorAll('.target-work-unit-option').forEach(card => {
        const checkbox = card.querySelector('.target-work-unit-checkbox');
        if (!checkbox) return;
        card.addEventListener('click', function(event) {
            if (event.target instanceof HTMLInputElement) {
                return;
            }
            if (checkbox.disabled) { return; }
            checkbox.checked = !checkbox.checked;
        });
        card.addEventListener('keypress', function(event) {
            if ((event.key === 'Enter' || event.key === ' ') && !checkbox.disabled) {
                event.preventDefault();
                checkbox.checked = !checkbox.checked;
            }
        });
    });

}); // Akhir DOMContentLoaded

    
</script>
@endpush