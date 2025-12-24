@php
    function terbilang($number) {
        $number = abs($number);
        $words = "";
        
        $units = [
            0 => 'nol',
            1 => 'satu',
            2 => 'dua',
            3 => 'tiga',
            4 => 'empat',
            5 => 'lima',
            6 => 'enam',
            7 => 'tujuh',
            8 => 'delapan',
            9 => 'sembilan',
            10 => 'sepuluh',
            11 => 'sebelas'
        ];
        
        if ($number < 12) {
            $words = $units[$number];
        } elseif ($number < 20) {
            $words = terbilang($number - 10) . ' belas';
        } elseif ($number < 100) {
            $words = terbilang($number / 10) . ' puluh ' . terbilang($number % 10);
        } elseif ($number < 200) {
            $words = 'seratus ' . terbilang($number - 100);
        } elseif ($number < 1000) {
            $words = terbilang($number / 100) . ' ratus ' . terbilang($number % 100);
        } elseif ($number < 2000) {
            $words = 'seribu ' . terbilang($number - 1000);
        } elseif ($number < 1000000) {
            $words = terbilang($number / 1000) . ' ribu ' . terbilang($number % 1000);
        } elseif ($number < 1000000000) {
            $words = terbilang($number / 1000000) . ' juta ' . terbilang($number % 1000000);
        } elseif ($number < 1000000000000) {
            $words = terbilang($number / 1000000000) . ' miliar ' . terbilang($number % 1000000000);
        } else {
            $words = terbilang($number / 1000000000000) . ' triliun ' . terbilang($number % 1000000000000);
        }
        
        return trim($words);
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Peminjaman Barang</title>
    {{-- Menggunakan Bootstrap dari CDN untuk kemudahan --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 3px double black; 
            padding-bottom: 15px;
        }
        .header h4 { 
            margin: 0;
            font-weight: bold;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            align-items: flex-start;
        }

        .signature-block {
            text-align: center;
            width: 50%;
            flex: 1;
        }

        .signature-space {
            height: 80px;
        }

        .signature-location {
            text-align: right;
            margin-top: 30px;
        }

        table.center {
            margin-left: auto;
            margin-right: auto;
            width: 80%;
        }

        .table-date-row td {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 11pt;
            border-top: 2px solid #dee2e6;
        }

        .table-date-label {
            color: #6c757d;
            font-size: 10pt;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-right: 8px;
        }

        .signature-name {
            margin-bottom: 2px;
            font-weight: bold;
        }

        .signature-rank {
            margin-top: 0;
            margin-bottom: 0;
        }

        @media print {
            .no-print {
                display: none;
            }

            @page {
                margin: 0;
            }
            body {
                margin: 0;
                padding: 0;
            }
        }

    </style>
</head>
<body>
    <div class="container">

        {{-- Tombol Cetak --}}
        <div class="no-print text-end mb-4">
            <button onclick="window.print()" class="btn btn-primary">Cetak Surat Ini</button>
        </div>

        <div class="header">
            <h4>SURAT TANDA BUKTI PEMINJAMAN BARANG</h4>
        </div>
        <br>
        <p>Dengan surat ini, saya yang bertanda tangan di bawah ini menyatakan telah meminjam barang-barang sebagai berikut:</p>
        
        {{-- Tabel ditengahkan dengan class 'center' --}}
        <table class="table table-bordered center">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="text-center" rowspan="2">Nama Barang</th>
                    <th scope="col" class="text-center" colspan="2">Jumlah</th>
                </tr>
                <tr>
                    <th scope="col" class="text-center" style="width: 15%;">Angka</th>
                    <th scope="col" class="text-center" style="width: 15%;">Huruf</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($peminjaman->detailPeminjaman as $detail)
                    <tr>
                        <td>
                            @if ($detail->barang)
                                {{-- Jika barang masih ada, tampilkan dari relasi --}}
                                {{ $detail->barang->nama_barang }}
                            @else
                                {{-- Jika barang sudah dihapus, tampilkan dari history --}}
                                {{ $detail->nama_barang_history }} <span class="text-danger">(Dihapus)</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $detail->jumlah_pinjam }}</td>
                        <td class="text-center">{{ ucfirst(str_replace('-', ' ', terbilang($detail->jumlah_pinjam))) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-date-row">
                    <td colspan="3" class="text-center">
                        <span class="table-date-label">Tanggal Peminjaman</span>
                        <span>{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->isoFormat('D MMMM YYYY') }}</span>
                    </td>
                </tr>
            </tfoot>
        </table>

        {{-- Tanda Tangan --}}
        <div class="signature-location">
            <p>Bandung, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</p>
        </div>
        <div class="signature-section">
            <div class="signature-block">
                <p class="fw-bold mt-2">Yang Meminjamkan<br>{{ $peminjaman->yang_meminjamkan ?? 'Paurduknis' }}</p>
                <div class="signature-space"></div>
                @if($peminjaman->yang_meminjamkan_nama)
                    <p class="signature-name">{{ $peminjaman->yang_meminjamkan_nama }}</p>
                    <p class="signature-rank">{{ $peminjaman->yang_meminjamkan_pangkat }} NRP {{ $peminjaman->yang_meminjamkan_nrp }}</p>
                @else
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                @endif
            </div>
            <div class="signature-block">
                <p class="fw-bold mt-2">Yang Menerima<br>&nbsp;</p>
                <div class="signature-space"></div>
                <p class="signature-name">{{ $peminjaman->user->name }}</p>
                <p class="signature-rank">{{ $peminjaman->user->pangkat }} NRP {{ $peminjaman->user->nrp }}</p>
            </div>
        </div>
        
        <div class="mt-4" style="text-align: center;">
            <p class="fw-bold">Mengetahui<br>{{ $peminjaman->mengetahui ?? 'Kainfolahta Kodiklat' }}</p>
            <br><br><br><br>
            @if($peminjaman->mengetahui_nama)
                <p class="fw-bold signature-name">{{ $peminjaman->mengetahui_nama }}</p>
                <p class="signature-rank">{{ $peminjaman->mengetahui_pangkat }} NRP {{ $peminjaman->mengetahui_nrp }}</p>
            @else
                <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
            @endif
        </div>
    </div>
</body>
</html>