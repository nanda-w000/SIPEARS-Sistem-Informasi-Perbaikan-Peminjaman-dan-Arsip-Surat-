@extends('layouts.arsip')

@section('title', 'Trash Surat')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Trash Surat</h1>
    <a href="{{ route('arsip.mails.index') }}" class="btn btn-secondary" style="min-width: 110px;">
      <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
  </div>

  <div class="card">
    <form id="trashedBulkForm" method="POST" action="{{ route('arsip.mails.bulk-restore') }}">
      @csrf
      <input type="hidden" id="bulkMethodInput">
      <div class="d-flex flex-wrap justify-content-between align-items-center px-3 py-3 border-bottom bg-light">
        <div class="d-flex align-items-center gap-3">
          <input type="checkbox" class="btn-check" id="trashedSelectAll" autocomplete="off">
          <label class="btn btn-outline-primary btn-sm" for="trashedSelectAll">
            <i class="bi bi-check2-square me-1"></i>Pilih semua
          </label>
          <small class="text-muted">Gunakan tombol pilih di kolom paling kanan.</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
          <button type="submit" class="btn btn-primary bulk-action-btn" data-action="{{ route('arsip.mails.bulk-restore') }}" data-method="POST" data-confirm="Pulihkan semua surat yang dipilih?" disabled id="bulkRestoreBtn">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Pulihkan Terpilih
          </button>
          <button type="submit" class="btn btn-danger bulk-action-btn" data-action="{{ route('arsip.mails.bulk-force-delete') }}" data-method="DELETE" data-confirm="Hapus permanen semua surat yang dipilih? Tindakan ini tidak dapat dibatalkan." disabled id="bulkForceDeleteBtn">
            <i class="bi bi-trash-fill me-1"></i>Hapus Permanen
          </button>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th style="width: 120px;">Tanggal</th>
              <th style="width: 150px;">Nomor</th>
              <th>Judul</th>
              <th style="width: 100px;">Arsip</th>
              <th style="width: 140px;">Jenis Surat</th>
              <th style="width: 140px;">Klasifikasi</th>
              <th style="width: 120px;">Pengirim</th>
              <th style="width: 120px;">Penerima</th>
              <th style="width: 180px;">Aksi</th>
              <th style="width: 150px;" class="text-center">Pilih</th>
            </tr>
          </thead>
          <tbody>
          @forelse($mails as $mail)
            <tr>
              <td class="px-3 py-3">{{ optional($mail->mail_date)->format('d/m/Y') }}</td>
              <td class="px-3 py-3">{{ $mail->number }}</td>
              <td class="px-3 py-3">{{ $mail->title }}</td>
              <td class="px-3 py-3">
                @if($mail->direction === 'incoming')
                  <span class="badge bg-success">Masuk</span>
                @else
                  <span class="badge bg-warning">Keluar</span>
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
              <td class="px-3 py-3">{{ $mail->sender ?? '-' }}</td>
              <td class="px-3 py-3">{{ $mail->recipient ?? '-' }}</td>
              <td class="px-3 py-3">
                <div class="d-flex gap-1">
                  <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#restoreModal{{ $mail->id }}" style="min-width: 85px;">
                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                  </button>
                  <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#forceDeleteModal{{ $mail->id }}" style="min-width: 85px;">
                    <i class="bi bi-trash-fill"></i> Hapus
                  </button>
                </div>
              </td>
              <td class="px-3 py-3 text-center">
                <input type="checkbox" class="btn-check trashed-checkbox" name="mail_ids[]" value="{{ $mail->id }}" id="trashed-checkbox-{{ $mail->id }}">
                <label class="btn btn-outline-secondary btn-sm w-100" for="trashed-checkbox-{{ $mail->id }}">
                  <i class="bi bi-check2-square me-1"></i>Pilih
                </label>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="11" class="text-center text-muted py-5">Tidak ada surat di Trash</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer d-flex justify-content-end">{{ $mails->links() }}</div>
    </form>
  </div>
</div>

{{-- Modal Restore --}}
@foreach($mails as $mail)
<div class="modal fade" id="restoreModal{{ $mail->id }}" tabindex="-1" aria-labelledby="restoreModalLabel{{ $mail->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="restoreModalLabel{{ $mail->id }}">
          <i class="bi bi-arrow-counterclockwise me-2"></i>Konfirmasi Pulihkan Surat
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <i class="bi bi-arrow-counterclockwise text-primary" style="font-size: 3rem;"></i>
        </div>
        <p class="text-center mb-2"><strong>Pulihkan surat ini dari Trash?</strong></p>
        <div class="alert alert-info mb-0">
          <small>
            <i class="bi bi-info-circle me-1"></i>
            <strong>Detail Surat:</strong><br>
            • Nomor: {{ $mail->number }}<br>
            • Judul: {{ Str::limit($mail->title, 50) }}<br>
            • Tanggal: {{ \Carbon\Carbon::parse($mail->mail_date)->format('d/m/Y') }}
          </small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width: 100px;">
          <i class="bi bi-x-circle me-1"></i>Batal
        </button>
        <form action="{{ route('arsip.mails.restore', $mail->id) }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-primary" style="min-width: 100px;">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Pulihkan
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Modal Force Delete --}}
<div class="modal fade" id="forceDeleteModal{{ $mail->id }}" tabindex="-1" aria-labelledby="forceDeleteModalLabel{{ $mail->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="forceDeleteModalLabel{{ $mail->id }}">
          <i class="bi bi-exclamation-octagon-fill me-2"></i>Konfirmasi Hapus Permanen
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
        </div>
        <p class="text-center mb-2"><strong>Hapus permanen surat ini beserta lampirannya?</strong></p>
        <div class="alert alert-danger mb-3">
          <small>
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            <strong>PERINGATAN:</strong><br>
            Tindakan ini akan <strong>menghapus permanen</strong> surat dan semua lampirannya.<br>
            <strong>Data tidak dapat dikembalikan!</strong>
          </small>
        </div>
        <div class="alert alert-info mb-0">
          <small>
            <i class="bi bi-info-circle me-1"></i>
            <strong>Detail Surat:</strong><br>
            • Nomor: {{ $mail->number }}<br>
            • Judul: {{ Str::limit($mail->title, 50) }}<br>
            • Lampiran: {{ $mail->attachments->count() }} file
          </small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width: 120px;">
          <i class="bi bi-x-circle me-1"></i>Batal
        </button>
        <form action="{{ route('arsip.mails.force-delete', $mail->id) }}" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger" style="min-width: 120px;">
            <i class="bi bi-trash-fill me-1"></i>Hapus Permanen
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endforeach

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const selectAll = document.getElementById('trashedSelectAll');
  const checkboxes = Array.from(document.querySelectorAll('.trashed-checkbox'));
  const bulkButtons = Array.from(document.querySelectorAll('.bulk-action-btn'));
  const form = document.getElementById('trashedBulkForm');
  const methodInput = document.getElementById('bulkMethodInput');

  function updateState() {
    const checked = checkboxes.filter(cb => cb.checked).length;
    bulkButtons.forEach(btn => btn.disabled = checked === 0);
    if (selectAll) {
      selectAll.indeterminate = checked > 0 && checked < checkboxes.length;
      selectAll.checked = checkboxes.length > 0 && checked === checkboxes.length;
    }
  }

  checkboxes.forEach(cb => cb.addEventListener('change', updateState));

  if (selectAll) {
    selectAll.addEventListener('change', function () {
      checkboxes.forEach(cb => cb.checked = selectAll.checked);
      updateState();
    });
  }

  bulkButtons.forEach(btn => {
    btn.addEventListener('click', function (e) {
      if (checkboxes.every(cb => !cb.checked)) {
        e.preventDefault();
        return;
      }
      form.action = btn.dataset.action;
      if (btn.dataset.method === 'DELETE') {
        methodInput.value = 'DELETE';
        methodInput.name = '_method';
      } else {
        methodInput.value = 'POST';
        methodInput.removeAttribute('name');
      }
      const message = btn.dataset.confirm || 'Lanjutkan aksi ini?';
      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });

  updateState();
});
</script>
@endpush
