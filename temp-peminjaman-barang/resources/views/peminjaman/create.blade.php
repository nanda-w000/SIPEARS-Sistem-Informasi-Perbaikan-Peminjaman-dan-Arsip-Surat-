@extends('layouts.peminjaman')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center my-4 flex-wrap gap-2">
        <h2 class="mb-0">Form Peminjaman Barang</h2>
        <a href="{{ route('peminjaman.index') }}" class="back-btn btn btn-secondary">
            <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Daftar
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-body">
                <div id="items-container">
                    {{-- Baris pertama untuk item --}}
                    <div class="row item-row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Barang</label>
                            <select name="barang_id[]" class="form-select" required>
                                <option value="">Pilih Barang</option>
                                @foreach ($barangs as $barang)
                                    <option value="{{ $barang->id }}">{{ $barang->nama_barang }} (Stok: {{ $barang->jumlah }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah_pinjam[]" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger remove-item-btn" style="display: none;">Hapus</button>
                        </div>
                    </div>
                </div>

                {{-- INPUT TANGGAL PEMINJAMAN DITAMBAHKAN DI SINI --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="tanggal_peminjaman" class="form-label">Tanggal Peminjaman</label>
                        <input type="date" id="tanggal_peminjaman" name="tanggal_peminjaman" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <hr>

                {{-- INFORMASI PIHAK YANG MEMINJAMKAN --}}
                <div class="card mb-3 border-success">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="bi bi-building me-2"></i>Informasi "Yang Meminjamkan"</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="yang_meminjamkan" class="form-label fw-semibold">Yang Meminjamkan</label>
                                <input type="text" id="yang_meminjamkan" name="yang_meminjamkan" class="form-control" value="Paurduknis" placeholder="Contoh: Paurduknis, dll">
                                <small class="text-muted">Nama Jabatan atau Posisi</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="yang_meminjamkan_nama" class="form-label">Nama</label>
                                <input type="text" id="yang_meminjamkan_nama" name="yang_meminjamkan_nama" class="form-control" placeholder="Nama pejabat">
                            </div>
                            <div class="col-md-4">
                                <label for="yang_meminjamkan_pangkat" class="form-label">Pangkat</label>
                                <input type="text" id="yang_meminjamkan_pangkat" name="yang_meminjamkan_pangkat" class="form-control" placeholder="Contoh: Letkol">
                            </div>
                            <div class="col-md-4">
                                <label for="yang_meminjamkan_nrp" class="form-label">NRP</label>
                                <input type="text" id="yang_meminjamkan_nrp" name="yang_meminjamkan_nrp" class="form-control" placeholder="NRP">
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2"><i class="bi bi-info-circle me-1"></i>Opsional: Isikan jika ingin menampilkan nama pejabat di surat</small>
                    </div>
                </div>

                {{-- INFORMASI PIHAK YANG MENGETAHUI --}}
                <div class="card mb-3 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-person-check me-2"></i>Informasi "Yang Mengetahui"</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="mengetahui" class="form-label fw-semibold">Yang Mengetahui</label>
                                <input type="text" id="mengetahui" name="mengetahui" class="form-control" value="Kainfolahta Kodiklat" placeholder="Contoh: Kainfolahta Kodiklat, Kepala Divisi, dll">
                                <small class="text-muted">Nama Jabatan atau Posisi</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="mengetahui_nama" class="form-label">Nama</label>
                                <input type="text" id="mengetahui_nama" name="mengetahui_nama" class="form-control" placeholder="Nama pejabat">
                            </div>
                            <div class="col-md-4">
                                <label for="mengetahui_pangkat" class="form-label">Pangkat</label>
                                <input type="text" id="mengetahui_pangkat" name="mengetahui_pangkat" class="form-control" placeholder="Contoh: Kolonel">
                            </div>
                            <div class="col-md-4">
                                <label for="mengetahui_nrp" class="form-label">NRP</label>
                                <input type="text" id="mengetahui_nrp" name="mengetahui_nrp" class="form-control" placeholder="NRP">
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2"><i class="bi bi-info-circle me-1"></i>Opsional: Isikan jika ingin menampilkan nama pejabat di surat</small>
                    </div>
                </div>

                <hr>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="add-item-btn" class="btn btn-success">Tambah Barang Lain</button>
                    <button type="submit" class="btn btn-primary">Pinjam Barang</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('items-container');
    const addItemBtn = document.getElementById('add-item-btn');

    const updateRemoveButtons = () => {
        const itemRows = container.querySelectorAll('.item-row');
        itemRows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-item-btn');
            if (itemRows.length > 1) {
                removeBtn.style.display = 'inline-block';
            } else {
                removeBtn.style.display = 'none';
            }
        });
    };

    addItemBtn.addEventListener('click', function () {
        const firstRow = container.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);
        newRow.querySelector('select').selectedIndex = 0;
        newRow.querySelector('input').value = 1;
        container.appendChild(newRow);
        updateRemoveButtons();
    });

    container.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item-btn')) {
            e.target.closest('.item-row').remove();
            updateRemoveButtons();
        }
    });

    updateRemoveButtons();
});
</script>
@endsection

