@extends('layouts.arsip')

@section('title', $mail->title)

@section('content')
<div class="container py-4">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ url()->previous() }}" class="btn btn-secondary mb-2" style="min-width: 120px;">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <h1 class="h2 fw-bold mb-0">Detail Surat</h1>
        </div>
        @if(in_array(auth()->user()->role, ['admin','co-admin']))
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteMailShowModal" style="min-width: 120px;">
                <i class="bi bi-trash"></i> Hapus
            </button>
        @endif
    </div>

    {{-- Title Card --}}
    <div class="card mb-3 border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="flex-shrink-0">
                    @if($mail->direction === 'incoming')
                        <div class="bg-success bg-opacity-10 text-success rounded p-3">
                            <i class="bi bi-inbox-fill fs-3"></i>
                        </div>
                    @else
                        <div class="bg-success bg-opacity-10 text-success rounded p-3">
                            <i class="bi bi-send-fill fs-3"></i>
                        </div>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <h2 class="h5 mb-2">{{ $mail->title }}</h2>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @if($mail->direction === 'incoming')
                            <span class="badge bg-success">Surat Masuk</span>
                        @else
                            <span class="badge bg-success">Surat Keluar</span>
                        @endif
                        @if($mail->letterType)
                            <span class="badge bg-secondary">{{ $mail->letterType->code }}</span>
                        @else
                            <span class="badge bg-secondary" title="Jenis surat unclassified atau telah dihapus">Unclassified</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-calendar3"></i> {{ $mail->mail_date_roman }} 
                        <span class="mx-2">•</span>
                        <i class="bi bi-person"></i> {{ $mail->user->name }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-3">
            {{-- Info Card --}}
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold" style="font-size: 1.15rem;">Informasi Surat</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Nomor Surat</small>
                        <strong>{{ $mail->number }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Jenis Surat</small>
                        @if($mail->letterType)
                            <strong>{{ $mail->letterType->code }}</strong>
                            <small class="d-block text-muted">{{ $mail->letterType->name }}</small>
                        @else
                            <span class="badge bg-secondary">Unclassified</span>
                            @if($mail->deleted_letter_type_name)
                                <small class="d-block text-muted mt-1" title="Jenis surat telah dihapus">
                                    <i class="bi bi-trash"></i> {{ $mail->deleted_letter_type_name }}
                                </small>
                            @endif
                        @endif
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Klasifikasi</small>
                        @if($mail->classification)
                            <strong>{{ $mail->classification->code }}</strong>
                            <small class="d-block text-muted">{{ $mail->classification->name }}</small>
                        @else
                            <span class="badge bg-secondary">Unclassified</span>
                            @if($mail->deleted_classification_name)
                                <small class="d-block text-muted mt-1" title="Klasifikasi telah dihapus">
                                    <i class="bi bi-trash"></i> {{ $mail->deleted_classification_name }}
                                </small>
                            @endif
                        @endif
                    </div>
                    @if($mail->sender)
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Pengirim</small>
                        <strong>{{ $mail->sender }}</strong>
                    </div>
                    @endif
                    @if($mail->recipient)
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Penerima</small>
                        <strong>{{ $mail->recipient }}</strong>
                    </div>
                    @endif
                    <hr class="my-3">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Ditambahkan Oleh</small>
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle overflow-hidden" style="width: 48px; height: 48px; background-color: #e9ecef;">
                                <img src="{{ $mail->user->profile_photo_url }}" alt="{{ $mail->user->name }}" class="w-100 h-100" style="object-fit: cover;">
                            </div>
                            <div>
                                <strong class="d-block">{{ $mail->user->name }}</strong>
                                <small class="text-muted">{{ $mail->created_at->isoFormat('D MMMM Y, HH:mm') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">

            {{-- Attachments Card --}}
            @if($mail->attachments->isNotEmpty())
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold" style="font-size: 1.15rem;">
                        <i class="bi bi-paperclip"></i> Lampiran Surat 
                        <span class="badge bg-secondary ms-2">{{ $mail->attachments->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($mail->attachments as $index => $attachment)
                        @if($index > 0)
                        <hr class="my-4">
                        @endif
                        
                        @php
                            $extension = strtolower(pathinfo($attachment->original_filename, PATHINFO_EXTENSION));
                            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                            $pdfExtensions = ['pdf'];
                            $officeExtensions = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
                            $viewUrl = route('arsip.attachments.view', $attachment);
                            $appUrl = config('app.url');
                            $isLocal = \Illuminate\Support\Str::contains($appUrl, ['127.0.0.1', 'localhost']);
                            $officeEmbedUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' . urlencode($viewUrl);
                        @endphp

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-text fs-5 text-success"></i>
                                    <span class="fw-medium" style="font-size: 1.05rem;">{{ $attachment->original_filename }}</span>
                                </div>
                                <a href="{{ route('arsip.attachments.download', $attachment) }}" class="btn btn-sm btn-success" style="min-width: 110px;">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            </div>

                            @if(in_array($extension, $imageExtensions))
                                {{-- Image Preview --}}
                                <div class="text-center bg-light rounded p-3">
                                    <img src="{{ $viewUrl }}" 
                                         alt="{{ $attachment->original_filename }}"
                                         class="img-fluid rounded shadow-sm"
                                         style="max-height: 500px;">
                                </div>
                            @elseif(in_array($extension, $pdfExtensions))
                                {{-- PDF Preview --}}
                                <div class="ratio" style="--bs-aspect-ratio: 75%;">
                                    <iframe src="{{ $viewUrl }}" 
                                            class="border rounded">
                                    </iframe>
                                </div>
                            @elseif(in_array($extension, $officeExtensions))
                                {{-- Microsoft Office Documents --}}
                                @if(!$isLocal)
                                    <div class="ratio" style="--bs-aspect-ratio: 75%;">
                                        <iframe src="{{ $officeEmbedUrl }}" class="border rounded w-100 h-100"></iframe>
                                    </div>
                                @else
                                    <div class="alert alert-info d-flex align-items-start" role="alert">
                                        <i class="bi bi-file-earmark-word fs-4 me-3"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="alert-heading mb-2">Dokumen Microsoft Office ({{ strtoupper($extension) }})</h6>
                                            <p class="mb-2 small">Preview inline untuk dokumen Office membutuhkan URL publik. Pada lingkungan lokal, klik tombol di bawah untuk membuka di tab baru.</p>
                                            <div class="d-flex gap-2">
                                                <a href="{{ $viewUrl }}" target="_blank" class="btn btn-sm btn-success" style="min-width: 140px;">
                                                    <i class="bi bi-box-arrow-up-right"></i> Buka di Tab Baru
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @else
                                {{-- Other files --}}
                                <div class="alert alert-secondary" role="alert">
                                    <small>Preview tidak tersedia. Silakan download file untuk melihat.</small>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Delete Surat --}}
<div class="modal fade" id="deleteMailShowModal" tabindex="-1" aria-labelledby="deleteMailShowModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="deleteMailShowModalLabel">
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
            • Judul: {{ $mail->title }}<br>
            • Tanggal: {{ \Carbon\Carbon::parse($mail->mail_date)->format('d/m/Y') }}<br>
            • Lampiran: {{ $mail->attachments->count() }} file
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
        <form method="POST" action="{{ route('arsip.mails.destroy', $mail) }}" class="d-inline">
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

@endsection