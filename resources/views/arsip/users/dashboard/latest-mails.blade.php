@props(['mails'])


<div x-data="{ page: 0, itemsPerPage: 20, mails: [...@js($mails)], get total(){ return this.mails.length } }" class="bg-white rounded-lg shadow">
    <div class="flex flex-row items-center justify-between p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Surat Terbaru</h2>
        <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-500" x-text="(page * itemsPerPage + 1) + '-' + Math.min((page + 1) * itemsPerPage, total) + ' dari ' + total"></span>
            <button type="button" class="px-2 py-1 border rounded text-gray-600 hover:bg-gray-100" :disabled="page === 0" @click="page = Math.max(0, page - 1)">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" class="px-2 py-1 border rounded text-gray-600 hover:bg-gray-100" :disabled="(page + 1) * itemsPerPage >= total" @click="page = Math.min(Math.ceil(total / itemsPerPage) - 1, page + 1)">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
    <div class="p-6 space-y-4">
        <template x-for="mail in mails.slice(page * itemsPerPage, (page + 1) * itemsPerPage)" :key="mail.id">
            <div class="border rounded-lg p-4 hover:bg-gray-50 cursor-pointer transition-colors" @click="$dispatch('view-mail', mail)">
                <div class="flex items-start justify-between">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-2 mb-2">
                            <h3 class="text-sm font-medium text-gray-900 truncate" x-text="mail.title"></h3>
                            <template x-if="mail.is_important">
                                <svg class="h-4 w-4 text-yellow-500 fill-current" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                            </template>
                            <template x-if="mail.is_hidden">
                                <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.94 17.94A10.06 10.06 0 0 1 12 20C7.03 20 2.73 16.11 1 12c.74-1.61 2.1-3.61 4.06-5.94M9.88 9.88A3 3 0 0 1 12 9c1.66 0 3 1.34 3 3 0 .39-.07.76-.18 1.11M6.1 6.1A9.77 9.77 0 0 1 12 4c4.97 0 9.27 3.89 11 8-1.02 2.22-2.77 4.61-5.06 6.94M1 1l22 22"/></svg>
                            </template>
                        </div>
                        <div class="flex items-center space-x-4 text-xs text-gray-500 mb-2">
                            <div class="flex items-center space-x-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="24" height="24" fill="none"/><path d="M4 4h16v16H4z" fill="none"/><path d="M22 6.5V18a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6.5M22 6.5V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v.5M22 6.5l-10 7L2 6.5"/></svg>
                                <span x-text="mail.number"></span>
                            </div>
                            <div class="flex items-center space-x-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                <span x-text="mail.mail_date_formatted"></span>
                            </div>
                            <template x-if="mail.sender">
                                <div class="flex items-center space-x-1">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a8.38 8.38 0 0 1 13 0"/></svg>
                                    <span x-text="mail.sender"></span>
                                </div>
                            </template>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span :class="mail.direction === 'incoming' ? 'bg-green-100 text-green-800' : 'bg-green-100 text-green-800'" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                <span x-text="mail.direction === 'incoming' ? 'Masuk' : 'Keluar'"></span>
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border border-gray-300" x-text="mail.classification.name"></span>
                            <template x-if="mail.attachments && mail.attachments.length > 0">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <span x-text="mail.attachments.length + ' Lampiran'"></span>
                                </span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <template x-if="mails.length === 0">
            <div class="text-center py-8 text-gray-500">
                <svg class="h-12 w-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="24" height="24" fill="none"/><path d="M4 4h16v16H4z" fill="none"/><path d="M22 6.5V18a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6.5M22 6.5V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v.5M22 6.5l-10 7L2 6.5"/></svg>
                <p>Tidak ada surat yang ditemukan</p>
            </div>
        </template>
    </div>
</div>

