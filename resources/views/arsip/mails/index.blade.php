@extends('layouts.arsip')

@section('title', 'Daftar Surat')

@section('content')
@php $isArsipAdmin = auth()->check() && auth()->user()->hasRole('admin-arsip'); @endphp
<div class="container-fluid py-4">
  {{-- Header --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-1 fw-bold">
        <i class="bi bi-envelope-fill me-2"></i>Daftar Surat
      </h1>
      <p class="text-muted mb-0">Total {{ $mails->total() }} surat ditemukan</p>
    </div>
    @auth
    <div class="d-flex gap-2 flex-wrap">
      <div class="btn-group">
        <a href="{{ route('arsip.mails.print') }}?{{ http_build_query(request()->query()) }}" class="btn btn-secondary" target="_blank" style="min-width: 110px;">
          <i class="bi bi-printer"></i> Cetak
        </a>
        <a href="{{ route('arsip.mails.export.csv') }}?{{ http_build_query(request()->query()) }}" class="btn btn-info text-white" style="min-width: 110px;">
          <i class="bi bi-download"></i> Ekspor CSV
        </a>
      </div>
      @endauth
      @can('arsip manage trash')
        <a href="{{ route('arsip.mails.trashed') }}" class="btn btn-danger" style="min-width: 110px;">
          <i class="bi bi-trash"></i> Trash
        </a>
      @endcan
    </div>
  </div>

  {{-- Filter Section --}}
  <div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
      <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold" style="font-size: 1.15rem;"><i class="bi bi-funnel"></i> Filter & Pencarian</h5>
        <button class="btn btn-sm btn-link text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
          <i class="bi bi-chevron-down"></i>
        </button>
      </div>
    </div>
    <div class="collapse show" id="filterCollapse">
      <div class="card-body">
        <form method="GET" action="{{ route('arsip.mails.index') }}" class="row g-3">
        {{-- Row 1: Cari --}}
        <div class="col-md-12">
          <label class="form-label fw-semibold" style="font-size: 1rem;">Cari</label>
          <input type="text" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Judul, nomor, pengirim, penerima..." style="font-size: 1rem;">
        </div>
        
        {{-- Row 2: Arsip Surat / Klasifikasi Surat / Jenis Surat --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-size: 1rem;">Arsip Surat</label>
          <select class="form-select" name="direction">
            <option value="" {{ $filters['direction'] ? '' : 'selected' }}>Semua Arsip</option>
            <option value="incoming" {{ $filters['direction'] === 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
            <option value="outgoing" {{ $filters['direction'] === 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-size: 1rem;">Klasifikasi Surat</label>
          <select class="form-select" name="classification_id">
            <option value="" {{ $filters['classification_id'] ? '' : 'selected' }}>Semua Klasifikasi</option>
            @foreach($classifications as $cls)
              @continue(strtolower($cls->code) === 'unclassified' && strtolower($cls->name) === 'unclassified')
              <option value="{{ $cls->id }}" {{ (string)$filters['classification_id'] === (string)$cls->id ? 'selected' : '' }}>{{ $cls->code }} - {{ $cls->name }}</option>
            @endforeach
            <option value="__unclassified__" {{ $filters['classification_id'] === '__unclassified__' ? 'selected' : '' }}>⚠︎ Unclassified saja</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold" style="font-size: 1rem;">Jenis Surat</label>
          <select class="form-select" name="letter_type_id">
            <option value="" {{ $filters['letter_type_id'] ? '' : 'selected' }}>Semua Jenis</option>
            @isset($letterTypes)
              @foreach($letterTypes as $lt)
                @continue(strtolower($lt->code) === 'unclassified' && strtolower($lt->name) === 'unclassified')
                <option value="{{ $lt->id }}" {{ (string)$filters['letter_type_id'] === (string)$lt->id ? 'selected' : '' }}>{{ $lt->code }} : {{ $lt->name }}</option>
              @endforeach
            @endisset
            <option value="__unclassified__" {{ $filters['letter_type_id'] === '__unclassified__' ? 'selected' : '' }}>⚠︎ Tanpa Jenis / Unclassified</option>
          </select>
        </div>
        
        {{-- Row 3: Rentang Tanggal / Sorting --}}
        <div class="col-md-6">
            <label class="form-label fw-semibold" style="font-size: 1rem;">Rentang Tanggal</label>
            <div class="d-flex gap-2">
                {{-- Hapus readonly, tambahkan id --}}
                <input type="text" id="start_date_display" name="start_date_display" value="{{ $filters['start_date'] ? \Carbon\Carbon::createFromFormat('Y-m-d', $filters['start_date'])->format('d/m/Y') : '' }}" class="form-control date-picker" placeholder="dd/mm/yyyy">
                {{-- Hapus readonly, tambahkan id --}}
                <input type="text" id="end_date_display" name="end_date_display" value="{{ $filters['end_date'] ? \Carbon\Carbon::createFromFormat('Y-m-d', $filters['end_date'])->format('d/m/Y') : '' }}" class="form-control date-picker" placeholder="dd/mm/yyyy">
                {{-- Input hidden untuk dikirim ke backend --}}
                <input type="hidden" id="start_date_hidden" name="start_date" value="{{ $filters['start_date'] }}">
                <input type="hidden" id="end_date_hidden" name="end_date" value="{{ $filters['end_date'] }}">
            </div>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold" style="font-size: 1rem;">Sorting</label>
          <div class="d-flex gap-2">
            <select name="sort_by" class="form-select">
              <option value="mail_date" {{ $filters['sort_by'] === 'mail_date' ? 'selected' : '' }}>Tanggal</option>
              <option value="number" {{ $filters['sort_by'] === 'number' ? 'selected' : '' }}>Nomor</option>
              <option value="title" {{ $filters['sort_by'] === 'title' ? 'selected' : '' }}>Judul</option>
              <option value="classification" {{ $filters['sort_by'] === 'classification' ? 'selected' : '' }}>Klasifikasi</option>
              <option value="created_at" {{ $filters['sort_by'] === 'created_at' ? 'selected' : '' }}>Dibuat</option>
            </select>
            <select name="sort_order" class="form-select" style="max-width: 140px;">
              <option value="desc" {{ $filters['sort_order'] === 'desc' ? 'selected' : '' }}>Terbaru</option>
              <option value="asc" {{ $filters['sort_order'] === 'asc' ? 'selected' : '' }}>Terlama</option>
            </select>
          </div>
        </div>
        
        <div class="col-md-12 d-flex justify-content-end gap-2">
          <a href="{{ route('arsip.mails.index') }}" class="btn btn-outline-secondary" style="min-width: 160px;">
            <i class="bi bi-x-circle"></i> Reset
          </a>
          <button class="btn btn-success" type="submit" style="min-width: 160px;">
            <i class="bi bi-search"></i> Terapkan Filter
          </button>
        </div>
      </form>
      </div>
    </div>
  </div>

  {{-- Table Section --}}
  @if($isArsipAdmin)
    <form id="bulkDeleteForm" action="{{ route('arsip.mails.bulk-destroy') }}" method="POST">
      @csrf
  @endif
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      @if($isArsipAdmin)
        <div class="d-flex flex-wrap justify-content-between align-items-center px-3 py-3 border-bottom bg-light">
          <div class="d-flex align-items-center gap-2">
            <input class="btn-check" type="checkbox" id="selectAllMails" autocomplete="off">
            <label class="btn btn-outline-primary btn-sm" for="selectAllMails">
              <i class="bi bi-check2-square me-1"></i> Pilih semua
            </label>
            <small class="text-muted">Checkbox berada di kolom paling kanan.</small>
          </div>
          <button type="submit" class="btn btn-danger" id="bulkDeleteButton" disabled>
            <i class="bi bi-trash-fill me-1"></i> Hapus Terpilih
          </button>
        </div>
      @endif
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
        <thead class="bg-light border-bottom">
          <tr>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted">Tanggal</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted">Nomor</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted">Judul Surat</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted">Arsip</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted">Jenis</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted">Klasifikasi</th>
            @if($isArsipAdmin)
              <th class="px-3 py-3 fw-semibold small text-uppercase text-muted">Satuan Kerja</th>
            @endif
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted text-center">Lampiran</th>
            @can('arsip delete')
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted text-center">Aksi</th>
            @endcan
            @if($isArsipAdmin)
              <th class="px-3 py-3 fw-semibold small text-uppercase text-muted text-center">Pilih</th>
            @endif
          </tr>
        </thead>
        <tbody>
          @forelse($mails as $mail)
            <tr class="border-bottom cursor-pointer" style="cursor: pointer;" onclick="window.location='{{ route('arsip.mails.show', $mail->id) }}'">
              <td class="px-3 py-3">
                <small class="text-muted">
                  {{ $mail->mail_date_roman ?? (optional(\Carbon\Carbon::parse($mail->mail_date))->format('d/m/Y') ?? '-') }}
                </small>
              </td>
              <td class="px-3 py-3">
                <code class="text-dark small">{{ $mail->number }}</code>
              </td>
              <td class="px-3 py-3">
                <span class="fw-medium text-dark d-block mb-1">
                  {{ $mail->title }}
                </span>
                <div class="small text-muted">
                  @if($mail->sender)
                    <i class="bi bi-person-fill"></i> {{ $mail->sender }}
                  @endif
                  @if($mail->sender && $mail->recipient)
                    <span class="mx-1">→</span>
                  @endif
                  @if($mail->recipient)
                    {{ $mail->recipient }}
                  @endif
                </div>
              </td>
              <td class="px-3 py-3">
                @if($mail->direction === 'incoming')
                  <span class="badge bg-success-subtle text-success border border-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-inbox-fill" viewBox="0 0 16 16">
                      <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4zm-1.17-.437A1.5 1.5 0 0 1 4.98 3h6.04a1.5 1.5 0 0 1 1.17.563l3.7 4.625a.5.5 0 0 1 .106.374l-.39 3.124A1.5 1.5 0 0 1 14.117 13H1.883a1.5 1.5 0 0 1-1.489-1.314l-.39-3.124a.5.5 0 0 1 .106-.374z"/>
                    </svg>
                    Masuk
                  </span>
                @else
                  <span class="badge bg-warning-subtle text-warning border border-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-send-fill" viewBox="0 0 16 16">
                      <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471z"/>
                    </svg>
                    Keluar
                  </span>
                @endif
              </td>
              <td class="px-3 py-3">
                @if($mail->letterType)
                  <strong class="d-block">{{ $mail->letterType->code }}</strong>
                  <small class="d-block text-muted mt-1">{{ $mail->letterType->name }}</small>
                @else
                  <span class="badge bg-secondary">Unclassified</span>
                  @if($mail->deleted_letter_type_name)
                    <small class="d-block text-muted mt-1" title="Jenis surat telah dihapus">
                      <i class="bi bi-trash"></i> {{ $mail->deleted_letter_type_name }}
                    </small>
                  @endif
                @endif
              </td>
              <td class="px-3 py-3">
                @if($mail->classification)
                  <strong class="d-block">{{ $mail->classification->code }}</strong>
                  <small class="text-muted">{{ $mail->classification->name }}</small>
                @else
                  <span class="badge bg-secondary">Unclassified</span>
                  @if($mail->deleted_classification_name)
                    <small class="d-block text-muted mt-1" title="Klasifikasi telah dihapus">
                      <i class="bi bi-trash"></i> {{ $mail->deleted_classification_name }}
                    </small>
                  @endif
                @endif
              </td>
              @if($isArsipAdmin)
                <td class="px-3 py-3">
                  @if($mail->workUnit)
                    <strong class="d-block">{{ $mail->workUnit->name }}</strong>
                    @if($mail->workUnit->code ?? false)
                      <small class="text-muted">Kode: {{ $mail->workUnit->code }}</small>
                    @endif
                  @elseif($mail->targetWorkUnits->isNotEmpty())
                    <strong class="d-block">{{ $mail->targetWorkUnits->pluck('name')->join(', ') }}</strong>
                  @else
                    <span class="text-muted">Tidak ditentukan</span>
                  @endif
                </td>
              @endif
              <td class="px-3 py-3 text-center">
                @php $count = $mail->attachments->count(); @endphp
                @if($count > 0)
                  <div class="dropstart d-inline-block">
                    <button class="btn btn-sm btn-success" type="button" data-bs-toggle="dropdown" style="min-width: 90px;" onclick="event.stopPropagation();">
                      <i class="bi bi-paperclip"></i> {{ $count }}
                    </button>
                      <ul class="dropdown-menu dropdown-menu-end">
                        @foreach($mail->attachments as $attachment)
                          <li>
                            @auth
                              {{-- Jika user login, tampilkan link download --}}
                              <a class="dropdown-item small" href="{{ route('arsip.attachments.download', $attachment) }}">
                                <i class="bi bi-file-earmark"></i> {{ \Illuminate\Support\Str::limit($attachment->original_filename, 35) }}
                              </a>
                            @else
                              {{-- Jika guest, tampilkan teks saja (tidak bisa diklik) --}}
                              <span class="dropdown-item-text small text-muted">
                                <i class="bi bi-file-earmark"></i> {{ \Illuminate\Support\Str::limit($attachment->original_filename, 35) }}
                              </span>
                            @endauth
                          </li>
                        @endforeach
                      </ul>
                  </div>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              @can('arsip delete')
                <td class="px-3 py-3 text-center">
                  <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteMailModal{{ $mail->id }}" title="Hapus Surat" style="min-width: 90px;" onclick="event.stopPropagation();">
                    <i class="bi bi-trash-fill me-1"></i> Hapus
                  </button>
                </td>
              @endcan
              @if($isArsipAdmin)
                <td class="px-3 py-3 text-center" onclick="event.stopPropagation();">
                  <input type="checkbox" name="mail_ids[]" value="{{ $mail->id }}" class="btn-check mail-checkbox" id="mail-checkbox-{{ $mail->id }}" autocomplete="off">
                  <label class="btn btn-outline-secondary btn-sm w-100" for="mail-checkbox-{{ $mail->id }}">
                    <i class="bi bi-check2-square me-1"></i>Pilih
                  </label>
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ (auth()->check() && auth()->user()->can('arsip delete')) ? ($isArsipAdmin ? 10 : 8) : ($isArsipAdmin ? 9 : 7) }}">
                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                <p class="mb-0">Tidak ada data surat</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    </div>
    @if($mails->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center">
      <div class="text-muted" style="font-size: 1rem;">
        Menampilkan {{ $mails->firstItem() }} - {{ $mails->lastItem() }} dari {{ $mails->total() }} surat
      </div>
      <div>
        {{ $mails->links() }}
      </div>
    </div>
    @endif
  </div>
  @if($isArsipAdmin)
    </form>
  @endif
</div>

{{-- Modal Delete Surat --}}
@foreach($mails as $mail)
<div class="modal fade" id="deleteMailModal{{ $mail->id }}" tabindex="-1" aria-labelledby="deleteMailModalLabel{{ $mail->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="deleteMailModalLabel{{ $mail->id }}">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Surat
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <i class="bi bi-archive text-warning" style="font-size: 3rem;"></i>
        </div>
        <p class="text-center mb-2"><strong>Yakin ingin menghapus surat ini?</strong></p>
        <div class="alert alert-info mb-3">
          <small>
            <i class="bi bi-info-circle me-1"></i>
            <strong>Detail Surat:</strong><br>
            • Nomor: {{ $mail->number }}<br>
            • Judul: {{ Str::limit($mail->title, 50) }}<br>
            • Tanggal: {{ \Carbon\Carbon::parse($mail->mail_date)->format('d/m/Y') }}<br>
            • Arah: {{ $mail->direction === 'incoming' ? 'Surat Masuk' : 'Surat Keluar' }}
          </small>
        </div>
        <div class="alert alert-warning mb-0">
          <small>
            <i class="bi bi-arrow-clockwise me-1"></i>
            Surat akan dipindahkan ke <strong>Trash</strong> dan dapat dipulihkan kembali.
          </small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width: 100px;">
          <i class="bi bi-x-circle me-1"></i>Batal
        </button>
        <form action="{{ route('arsip.mails.destroy', $mail) }}" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger" style="min-width: 100px;">
            <i class="bi bi-trash-fill me-1"></i>Hapus
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endforeach

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const bulkDeleteForm = document.getElementById('bulkDeleteForm');
    const bulkDeleteButton = document.getElementById('bulkDeleteButton');
    const selectAllMails = document.getElementById('selectAllMails');
    const mailCheckboxes = Array.from(document.querySelectorAll('.mail-checkbox'));

    const startDateDisplay = document.getElementById('start_date_display');
    const endDateDisplay = document.getElementById('end_date_display');
    const startDateHidden = document.getElementById('start_date_hidden');
    const endDateHidden = document.getElementById('end_date_hidden');

    function toYMD(d){ const y=d.getFullYear(); const m=("0"+(d.getMonth()+1)).slice(-2); const day=("0"+d.getDate()).slice(-2); return `${y}-${m}-${day}`; }

    if (window.flatpickr && startDateDisplay && startDateHidden) {
        flatpickr(startDateDisplay, { // Target ID display
            dateFormat: "d/m/Y",
            allowInput: true,
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length > 0) { /* ... format Y-m-d ... */ startDateHidden.value = toYMD(selectedDates[0]); } else { startDateHidden.value = ''; }
            }
        });
    }
     if (window.flatpickr && endDateDisplay && endDateHidden) {
         flatpickr(endDateDisplay, { // Target ID display
             dateFormat: "d/m/Y",
             allowInput: true,
             onChange: function(selectedDates, dateStr, instance) {
                 if (selectedDates.length > 0) { /* ... format Y-m-d ... */ endDateHidden.value = toYMD(selectedDates[0]); } else { endDateHidden.value = ''; }
             }
         });
     }
    function refreshBulkState() {
        if (!bulkDeleteButton) {
            return;
        }
        const anyChecked = mailCheckboxes.some(cb => cb.checked);
        bulkDeleteButton.disabled = !anyChecked;
        if (selectAllMails) {
            const total = mailCheckboxes.length;
            const checked = mailCheckboxes.filter(cb => cb.checked).length;
            selectAllMails.indeterminate = checked > 0 && checked < total;
            selectAllMails.checked = total > 0 && checked === total;
        }
    }

    mailCheckboxes.forEach(cb => cb.addEventListener('change', refreshBulkState));

    if (selectAllMails) {
        selectAllMails.addEventListener('change', function() {
            mailCheckboxes.forEach(cb => {
                cb.checked = selectAllMails.checked;
            });
            refreshBulkState();
        });
    }

    if (bulkDeleteForm && bulkDeleteButton) {
        bulkDeleteForm.addEventListener('submit', function(event) {
            if (bulkDeleteButton.disabled) {
                event.preventDefault();
                return;
            }
            if (!confirm('Hapus semua surat yang dipilih dan pindahkan ke Trash?')) {
                event.preventDefault();
            }
        });
    }

    refreshBulkState();
});
</script>
@endpush
