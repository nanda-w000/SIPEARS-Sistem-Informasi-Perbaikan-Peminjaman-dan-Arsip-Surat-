@extends('layouts.arsip')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4" style="max-width: 1400px;">
  {{-- Header Section --}}
  <div class="mb-4">
    <h1 class="h3 mb-1 fw-bold">
      <i class="bi bi-grid-1x2-fill me-2"></i>Dashboard
    </h1>
    @if($user)
      <p class="text-muted mb-0 fs-5">Selamat datang, <span class="fw-semibold">{{ $user->name }}</span></p>
    @else
      <p class="text-muted mb-0 fs-5">Selamat datang, Tamu</p>
    @endif
  </div>

  {{-- Statistics Cards --}}
  <div class="row g-3 mb-4">
    <div class="col-lg-4 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                  <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z"/>
                </svg>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-0 text-muted small text-uppercase">Total Surat</h6>
              <h2 class="mb-0 fw-bold">{{ number_format($stats['total_all'] ?? 0) }}</h2>
              <small class="text-muted">Semua arsip surat</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-inbox-fill" viewBox="0 0 16 16">
                  <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4zm-1.17-.437A1.5 1.5 0 0 1 4.98 3h6.04a1.5 1.5 0 0 1 1.17.563l3.7 4.625a.5.5 0 0 1 .106.374l-.39 3.124A1.5 1.5 0 0 1 14.117 13H1.883a1.5 1.5 0 0 1-1.489-1.314l-.39-3.124a.5.5 0 0 1 .106-.374z"/>
                </svg>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-0 text-muted small text-uppercase">Total Surat Masuk</h6>
              <h2 class="mb-0 fw-bold">{{ number_format($stats['total_incoming'] ?? 0) }}</h2>
              <small class="text-muted">Surat masuk</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-send-fill" viewBox="0 0 16 16">
                  <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471z"/>
                </svg>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-0 text-muted small text-uppercase">Total Surat Keluar</h6>
              <h2 class="mb-0 fw-bold">{{ number_format($stats['total_outgoing'] ?? 0) }}</h2>
              <small class="text-muted">Surat keluar</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-lg-4 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0" style="width: 60px;">
              <div class="bg-primary bg-opacity-5 text-primary rounded-circle p-1 d-flex align-items-center justify-content-center mx-auto" style="width: 14px; height: 14px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
                  <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z"/>
                </svg>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-0 text-muted small text-uppercase">Total Surat Bulan Ini</h6>
              <h2 class="mb-0 fw-bold">{{ number_format($stats['month_all'] ?? 0) }}</h2>
              <small class="text-muted">{{ now()->locale('id')->format('F Y') }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0" style="width: 60px;">
              <div class="bg-success bg-opacity-5 text-success rounded-circle p-1 d-flex align-items-center justify-content-center mx-auto" style="width: 14px; height: 14px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" fill="currentColor" class="bi bi-inbox-fill" viewBox="0 0 16 16">
                  <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4zm-1.17-.437A1.5 1.5 0 0 1 4.98 3h6.04a1.5 1.5 0 0 1 1.17.563l3.7 4.625a.5.5 0 0 1 .106.374l-.39 3.124A1.5 1.5 0 0 1 14.117 13H1.883a1.5 1.5 0 0 1-1.489-1.314l-.39-3.124a.5.5 0 0 1 .106-.374z"/>
                </svg>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-0 text-muted small text-uppercase">Total Surat Masuk Bulan Ini</h6>
              <h2 class="mb-0 fw-bold">{{ number_format($stats['month_incoming'] ?? 0) }}</h2>
              <small class="text-muted">Periode {{ now()->locale('id')->format('F Y') }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0" style="width: 60px;">
              <div class="bg-warning bg-opacity-5 text-warning rounded-circle p-1 d-flex align-items-center justify-content-center mx-auto" style="width: 14px; height: 14px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" fill="currentColor" class="bi bi-send-fill" viewBox="0 0 16 16">
                  <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471z"/>
                </svg>
              </div>
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-0 text-muted small text-uppercase">Total Surat Keluar Bulan Ini</h6>
              <h2 class="mb-0 fw-bold">{{ number_format($stats['month_outgoing'] ?? 0) }}</h2>
              <small class="text-muted">Periode {{ now()->locale('id')->format('F Y') }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Quick Actions --}}
@can('arsip delete')
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <h5 class="card-title mb-3 fw-semibold">⚡ Aksi Cepat</h5>
      <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('arsip.mails.index', ['direction' => 'incoming']) }}" class="btn btn-outline-success">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-inbox me-1" viewBox="0 0 16 16">
            <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4zm-1.17-.437A1.5 1.5 0 0 1 4.98 3h6.04a1.5 1.5 0 0 1 1.17.563l3.7 4.625a.5.5 0 0 1 .106.374l-.39 3.124A1.5 1.5 0 0 1 14.117 13H1.883a1.5 1.5 0 0 1-1.489-1.314l-.39-3.124a.5.5 0 0 1 .106-.374z"/>
          </svg>
          Lihat Semua Surat Masuk
        </a>
        <a href="{{ route('arsip.mails.index', ['direction' => 'outgoing']) }}" class="btn btn-outline-warning">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send me-1" viewBox="0 0 16 16">
            <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76z"/>
          </svg>
          Lihat Semua Surat Keluar
        </a>
      </div>
    </div>
  </div>
@endcan

  {{-- Recent Mails Table --}}
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
      <h5 class="mb-0 fw-semibold">📬 Surat Terbaru</h5>
      @auth
      <a href="{{ route('arsip.mails.index') }}" class="btn btn-sm btn-outline-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-arrow-right me-1" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
        </svg>
        Lihat Semua
      </a>
      @endauth
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted" style="width: 120px;">Tanggal</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted" style="width: 160px;">Nomor</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted">Judul Surat</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted" style="width: 120px;">Arsip</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted" style="width: 190px;">Jenis</th>
            <th class="px-3 py-3 fw-semibold small text-uppercase text-muted" style="width: 200px;">Satuan Kerja</th>
          </tr>
        </thead>
        <tbody>
          @forelse($mails as $mail)
            @php
              $canViewDetail = $user && ($user->hasRole('admin-arsip') || ($user->work_unit_id && $mail->work_unit_id && $user->work_unit_id === $mail->work_unit_id));
              $restrictionMessage = null;
              if(!$user) {
                $restrictionMessage = 'Masuk untuk melihat detail surat.';
              } elseif(!$canViewDetail) {
                $restrictionMessage = 'Detail hanya tersedia untuk Satuan Kerja terkait atau admin.';
              }
            @endphp
            <tr @if($canViewDetail) class="cursor-pointer" style="cursor: pointer;" onclick="window.location='{{ route('arsip.mails.show', $mail->id) }}'" @else style="cursor: not-allowed;" title="{{ $restrictionMessage }}" @endif>
              <td class="px-3 py-3">
                <small class="text-muted">{{ $mail->mail_date_roman ?? (optional(\Carbon\Carbon::parse($mail->mail_date))->format('d/m/Y') ?? '-') }}</small>
              </td>
              <td class="px-3 py-3">
                <code class="text-dark small">{{ $mail->number }}</code>
              </td>
              <td class="px-3 py-3">
                <span class="fw-medium text-dark">
                  {{ $mail->title }}
                </span>
                @if($restrictionMessage)
                  <small class="d-block text-muted mt-1">{{ $restrictionMessage }}</small>
                @endif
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
                  <small class="text-muted">{{ $mail->letterType->name }}</small>
                @elseif($mail->deleted_letter_type_name)
                  <small class="text-muted">{{ $mail->deleted_letter_type_name }}</small>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td class="px-3 py-3">
                @if($mail->workUnit)
                  <strong class="d-block">{{ $mail->workUnit->name }}</strong>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5">
                <div class="text-muted">
                  <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-inbox mb-3 opacity-50" viewBox="0 0 16 16">
                    <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4zm-1.17-.437A1.5 1.5 0 0 1 4.98 3h6.04a1.5 1.5 0 0 1 1.17.563l3.7 4.625a.5.5 0 0 1 .106.374l-.39 3.124A1.5 1.5 0 0 1 14.117 13H1.883a1.5 1.5 0 0 1-1.489-1.314l-.39-3.124a.5.5 0 0 1 .106-.374z"/>
                  </svg>
                  <p class="mb-0">Tidak ada data surat</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
