@props(['stats'])

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-3 gap-4">
    <!-- Total Surat -->
    <div class="bg-green-50 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="flex flex-row items-center justify-between space-y-0 pb-2 p-4">
            <span class="text-sm font-medium text-gray-600">Surat Bulan Ini</span>
            <span class="p-1 rounded-full bg-green-100">
                <svg class="h-3 w-3 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="24" height="24" fill="none"/><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            </span>
        </div>
        <div class="px-4 pb-4">
            <div class="text-2xl font-bold">{{ $stats['suratBulanIni'] }}</div>
        </div>
    </div>
    <!-- Surat Masuk -->
    <div class="bg-orange-50 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="flex flex-row items-center justify-between space-y-0 pb-2 p-4">
            <span class="text-sm font-medium text-gray-600">Surat Masuk</span>
            <span class="p-1 rounded-full bg-orange-100">
                <svg class="h-3 w-3 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="24" height="24" fill="none"/><path d="M12 5v14m7-7H5"/></svg>
            </span>
        </div>
        <div class="px-4 pb-4">
            <div class="text-2xl font-bold">{{ $stats['suratMasuk'] }}</div>
        </div>
    </div>
    <!-- Surat Keluar -->
    <div class="bg-purple-50 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="flex flex-row items-center justify-between space-y-0 pb-2 p-4">
            <span class="text-sm font-medium text-gray-600">Surat Keluar</span>
            <span class="p-1 rounded-full bg-purple-100">
                <svg class="h-3 w-3 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="24" height="24" fill="none"/><path d="M12 19V5m7 7H5"/></svg>
            </span>
        </div>
        <div class="px-4 pb-4">
            <div class="text-2xl font-bold">{{ $stats['suratKeluar'] }}</div>
        </div>
    </div>
    <!-- Surat Penting -->
    <div class="bg-yellow-50 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="flex flex-row items-center justify-between space-y-0 pb-2 p-4">
            <span class="text-sm font-medium text-gray-600">Surat Penting</span>
            <span class="p-1 rounded-full bg-yellow-100">
                <svg class="h-3 w-3 text-yellow-600" fill="currentColor" stroke="none" viewBox="0 0 24 24"><rect width="24" height="24" fill="none"/><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            </span>
        </div>
        <div class="px-4 pb-4">
            <div class="text-2xl font-bold">{{ $stats['suratPenting'] }}</div>
        </div>
    </div>
    <!-- Surat Tersembunyi -->
    <div class="bg-gray-50 rounded-lg shadow hover:shadow-md transition-shadow">
        <div class="flex flex-row items-center justify-between space-y-0 pb-2 p-4">
            <span class="text-sm font-medium text-gray-600">Surat Tersembunyi</span>
            <span class="p-1 rounded-full bg-gray-100">
                <svg class="h-3 w-3 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="24" height="24" fill="none"/><path d="M17.94 17.94A10.06 10.06 0 0 1 12 20C7.03 20 2.73 16.11 1 12c.74-1.61 2.1-3.61 4.06-5.94M9.88 9.88A3 3 0 0 1 12 9c1.66 0 3 1.34 3 3 0 .39-.07.76-.18 1.11M6.1 6.1A9.77 9.77 0 0 1 12 4c4.97 0 9.27 3.89 11 8-1.02 2.22-2.77 4.61-5.06 6.94M1 1l22 22"/></svg>
            </span>
        </div>
        <div class="px-4 pb-4">
            <div class="text-2xl font-bold">{{ $stats['suratTersembunyi'] }}</div>
        </div>
    </div>
</div>