<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Daftar Surat</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700" rel="stylesheet" />
    <style>
        :root { --text:#111827; --muted:#6b7280; --border:#e5e7eb; }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; color: var(--text); }
        .container { max-width: 1000px; margin: 0 auto; padding: 24px; }
        h1 { font-size: 20px; margin: 0 0 6px 0; }
        .subtitle { color: var(--muted); font-size: 12px; margin-bottom: 16px; }
        .table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .table th, .table td { border: 1px solid var(--border); padding: 8px 10px; vertical-align: top; }
        .table th { text-align: left; background: #f9fafb; font-weight: 600; }
        .meta { display: flex; justify-content: space-between; align-items: center; margin: 12px 0 18px; font-size: 12px; color: var(--muted); }
        .badge { display:inline-block; padding: 2px 6px; font-size: 10px; border-radius: 9999px; border:1px solid var(--border); }
        .badge.green { background:#ecfdf5; color:#065f46; border-color:#a7f3d0; }
        .badge.blue { background:#eff6ff; color:#1e40af; border-color:#bfdbfe; }
        .badge.yellow { background:#fef3c7; color:#92400e; border-color:#fde68a; }
        .badge.gray { background:#f3f4f6; color:#374151; border-color:#e5e7eb; }
        @media print { .no-print { display: none !important; } body { margin: 0; } }
        .actions { margin-bottom: 16px; display: flex; gap: 8px; }
        .btn { border:1px solid var(--border); background:white; color:#111827; padding:6px 10px; border-radius:8px; font-size:12px; text-decoration:none; }
    </style>
</head>
<body>
<div class="container">
    <div class="meta no-print">
        <div>
            <h1>Daftar Surat</h1>
            <div class="subtitle">Dicetak pada {{ now()->format('d/m/Y H:i') }}</div>
        </div>
        <div class="actions">
            <a href="{{ url()->previous() }}" class="btn">Kembali</a>
            <a href="{{ route('arsip.mails.export.csv') }}?{{ http_build_query(request()->query()) }}" class="btn">Download CSV</a>
            <button class="btn" onclick="window.print()">Cetak</button>
        </div>
    </div>

    <table class="table">
        <thead>
        <tr>
            <th style="width: 160px;">Satuan Kerja</th>
            <th style="width: 90px;">Tanggal</th>
            <th style="width: 120px;">Nomor</th>
            <th>Judul</th>
            <th style="width: 90px;">Arsip</th>
            <th style="width: 120px;">Jenis</th>
            <th style="width: 160px;">Klasifikasi</th>
            <th style="width: 140px;">Pengirim</th>
            <th style="width: 140px;">Penerima</th>
        </tr>
        </thead>
        <tbody>
        @forelse($mails as $mail)
            <tr>
                <td>{{ $mail->workUnit->name ?? '-' }}</td>
                <td>{{ $mail->mail_date_roman ?? (optional(\Carbon\Carbon::parse($mail->mail_date))->format('d/m/Y') ?? '-') }}</td>
                <td>{{ $mail->number }}</td>
                <td>{{ $mail->title }}</td>
                <td>
                    @if($mail->direction === 'incoming')
                        <span class="badge green">Masuk</span>
                    @else
                        <span class="badge blue">Keluar</span>
                    @endif
                </td>
                <td>{{ $mail->letterType->name ?? '-' }}</td>
                <td>{{ $mail->classification->code ?? '-' }} {{ $mail->classification ? ' - '.$mail->classification->name : '' }}</td>
                <td>{{ $mail->sender ?? '-' }}</td>
                <td>{{ $mail->recipient ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align:center; color:#6b7280;">Tidak ada data</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
