@props(['mail'])

<div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow cursor-pointer" @click="$dispatch('view-mail', mail)">
    <div class="p-4 space-y-3">
        <!-- Header -->
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center space-x-2 mb-1">
                    <span class="text-sm font-medium text-gray-500">{{ $mail->nomor }}</span>
                    @if($mail->isPenting)
                        <svg class="h-4 w-4 text-yellow-500 fill-current" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    @endif
                    @if($mail->isTersembunyi)
                        <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.94 17.94A10.06 10.06 0 0 1 12 20C7.03 20 2.73 16.11 1 12c.74-1.61 2.1-3.61 4.06-5.94M9.88 9.88A3 3 0 0 1 12 9c1.66 0 3 1.34 3 3 0 .39-.07.76-.18 1.11M6.1 6.1A9.77 9.77 0 0 1 12 4c4.97 0 9.27 3.89 11 8-1.02 2.22-2.77 4.61-5.06 6.94M1 1l22 22"/></svg>
                    @endif
                </div>
                <h3 class="font-semibold text-gray-900 line-clamp-2 mb-2">{{ $mail->judul }}</h3>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" @click.stop="$dispatch('view-mail', mail)">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </button>
        </div>
        <!-- Mail Info -->
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    @if($mail->jenis === 'masuk')
                        <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    @else
                        <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                    @endif
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $mail->jenis === 'masuk' ? 'bg-green-100 text-green-800' : 'bg-green-100 text-green-800' }}">
                        {{ $mail->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border border-gray-300">{{ $mail->klasifikasi }}</span>
                </div>
                <div class="flex items-center space-x-1 text-sm text-gray-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    <span>{{ \Carbon\Carbon::parse($mail->tanggal)->locale('id')->isoFormat('D MMM Y') }}</span>
                </div>
            </div>
            @if($mail->pengirim || $mail->penerima)
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a8.38 8.38 0 0 1 13 0"/></svg>
                    <span>
                        {{ $mail->jenis === 'masuk' ? 'Dari: ' . $mail->pengirim : 'Kepada: ' . $mail->penerima }}
                    </span>
                </div>
            @endif
            @if(count($mail->lampiran) > 0)
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="24" height="24" fill="none"/><path d="M4 4h16v16H4z" fill="none"/><path d="M22 6.5V18a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6.5M22 6.5V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v.5M22 6.5l-10 7L2 6.5"/></svg>
                    <span>{{ count($mail->lampiran) }} lampiran</span>
                </div>
            @endif
        </div>
    </div>
</div>
