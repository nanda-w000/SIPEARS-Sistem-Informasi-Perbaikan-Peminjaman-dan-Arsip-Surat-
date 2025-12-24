<?php

namespace App\Http\Controllers\Arsip;

use App\Http\Controllers\Controller;
use App\Models\Arsip\MailAttachment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function download(MailAttachment $attachment)
    {
        $user = Auth::user();
        $mail = $attachment->mail()->withTrashed()->with('classification')->first();

        // Validasi keberadaan file
        if (!Storage::disk('local')->exists($attachment->filename)) {
            abort(404);
        }

        $code = optional($mail->classification)->code;
        $isHidden = (bool) optional($mail)->is_hidden;

        // Aturan akses download lampiran
        if (!$user) {
            // Guest: TIDAK BISA download lampiran sama sekali
            abort(403, 'Harap login terlebih dahulu untuk mendownload lampiran.');
        }

        // User yang sudah login
        if ($user->hasRole('admin-arsip')) {
            // Admin: Full access, bisa download semua lampiran
        } elseif ($user->hasRole('co-admin-arsip')) {
            // Co-Admin: Tidak bisa download surat hidden atau klasifikasi SR (Sangat Rahasia)
            //abort_if($isHidden || $code === 'SR', 403, 'Anda tidak memiliki akses untuk mendownload lampiran ini.');
        } elseif ($user->hasRole('user-arsip')) {
            // User: Hanya bisa download klasifikasi B (Biasa) dan tidak hidden
            abort_if($isHidden || $code !== 'B', 403, 'Anda hanya dapat mendownload lampiran dengan klasifikasi Biasa.');
        } else {
            // Role lain (jika ada): Tidak bisa download
            abort(403, 'Anda tidak memiliki akses untuk mendownload lampiran.');
        }

        return Storage::disk('local')->download($attachment->filename, $attachment->original_filename);
    }

    public function view(MailAttachment $attachment)
    {
        $user = Auth::user();
        $mail = $attachment->mail()->withTrashed()->with('classification')->first();

        if (!Storage::disk('local')->exists($attachment->filename)) {
            abort(404);
        }

        $code = optional($mail->classification)->code;
        $isHidden = (bool) optional($mail)->is_hidden;

        // Aturan akses view lampiran (sama seperti download)
        if (!$user) {
            // Guest: TIDAK BISA view lampiran sama sekali
            abort(403, 'Harap login terlebih dahulu untuk melihat lampiran.');
        }

        // User yang sudah login
        if ($user->hasRole('admin-arsip')) {
            // Admin: Full access
        } elseif ($user->hasRole('co-admin-arsip')) {
            // Co-Admin: Tidak bisa view surat hidden atau klasifikasi SR
            //abort_if($isHidden || $code === 'SR', 403, 'Anda tidak memiliki akses untuk melihat lampiran ini.');
        } elseif ($user->hasRole('user-arsip')) {
            // User: Hanya bisa view klasifikasi B (Biasa) dan tidak hidden
            abort_if($isHidden || $code !== 'B', 403, 'Anda hanya dapat melihat lampiran dengan klasifikasi Biasa.');
        } else {
            // Role lain: Tidak bisa view
            abort(403, 'Anda tidak memiliki akses untuk melihat lampiran.');
        }

        $absolutePath = Storage::disk('local')->path($attachment->filename);
        return response()->file($absolutePath, [
            'Content-Type' => $attachment->mime_type,
        ]);
    }
}
