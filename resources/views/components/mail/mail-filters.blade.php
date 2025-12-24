@props(['filters'])

{{-- Mail Filters Component --}}
<form x-data="{
    submit() { this.$refs.filterForm.submit() },
    reset() {
        document.getElementById('search').value = '';
        document.getElementById('direction').value = '';
        document.getElementById('classification_id').value = '';
        document.getElementById('status').value = '';
        document.getElementById('start_date').value = '';
        document.getElementById('end_date').value = '';
        this.$refs.filterForm.submit();
    }
}" method="GET" x-ref="filterForm" class="mb-6" action="{{ route('mail.index') }}">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title flex items-center space-x-2">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <span>Filter & Pencarian</span>
            </h2>
        </div>
        <div class="card-body space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="space-y-2">
                    <label for="search" class="form-label">Cari Surat</label>
                    <input id="search" name="search" class="form-input" placeholder="Judul, nomor, pengirim..." value="{{ $filters['search'] ?? '' }}" />
                </div>
                <div class="space-y-2">
                    <label for="direction" class="form-label">Jenis Surat</label>
                    <select id="direction" name="direction" class="form-select" @change="submit()">
                        <option value="">Semua Arsip</option>
                        <option value="incoming" {{ ($filters['direction'] ?? '') == 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                        <option value="outgoing" {{ ($filters['direction'] ?? '') == 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="classification_id" class="form-label">Klasifikasi</label>
                    <select id="classification_id" name="classification_id" class="form-select" @change="submit()">
                        <option value="">Semua Klasifikasi</option>
                        @foreach($classifications ?? [] as $classification)
                            <option value="{{ $classification->id }}" {{ ($filters['classification_id'] ?? '') == $classification->id ? 'selected' : '' }}>
                                {{ $classification->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select" @change="submit()">
                        <option value="">Semua Status</option>
                        <option value="important" {{ ($filters['status'] ?? '') == 'important' ? 'selected' : '' }}>Penting</option>
                        <option value="hidden" {{ ($filters['status'] ?? '') == 'hidden' ? 'selected' : '' }}>Tersembunyi</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                </div>
                <div class="space-y-2">
                    <label for="end_date" class="form-label">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" class="form-input" value="{{ $filters['end_date'] ?? '' }}" @change="submit()" />
                </div>
                <div class="space-y-2">
                    <label class="form-label">Urutkan</label>
                    <div class="grid grid-cols-2 gap-2">
                        @php $sb = $filters['sort_by'] ?? 'mail_date'; $so = $filters['sort_order'] ?? 'desc'; @endphp
                        <select id="sort_by" name="sort_by" class="form-select" @change="submit()">
                            <option value="mail_date" {{ $sb==='mail_date' ? 'selected' : '' }}>Tanggal</option>
                            <option value="number" {{ $sb==='number' ? 'selected' : '' }}>Nomor</option>
                            <option value="title" {{ $sb==='title' ? 'selected' : '' }}>Judul</option>
                            <option value="created_at" {{ $sb==='created_at' ? 'selected' : '' }}>Dibuat</option>
                        </select>
                        <select id="sort_order" name="sort_order" class="form-select" @change="submit()">
                            <option value="asc" {{ $so==='asc' ? 'selected' : '' }}>Naik</option>
                            <option value="desc" {{ $so==='desc' ? 'selected' : '' }}>Turun</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                @php
                    $qs = http_build_query(array_filter($filters ?? []));
                    $exportUrl = route('mails.export.csv') . ($qs ? ('?'.$qs) : '');
                    $printUrl = route('mails.print') . ($qs ? ('?'.$qs) : '');
                @endphp
                <div class="flex gap-2">
                    <a href="{{ $exportUrl }}" class="btn btn-outline">Export CSV</a>
                    <a href="{{ $printUrl }}" target="_blank" class="btn btn-outline">Print</a>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <button type="button" @click="reset()" class="btn btn-outline flex items-center space-x-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><polyline points="23 20 23 14 17 14"/><path d="M20.49 9A9 9 0 1 0 21 12.55"/></svg>
                        <span>Reset Filter</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>