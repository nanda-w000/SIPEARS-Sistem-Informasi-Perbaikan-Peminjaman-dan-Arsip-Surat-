<?php

namespace App\Http\Controllers\Arsip;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Arsip\Mail;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data user jika login, jika tidak maka akan null (aman untuk Guest)
        $user = Auth::user();

        // Query dasar untuk surat
        $mailsQuery = Mail::with(['classification', 'letterType', 'user', 'workUnit'])
                        ->orderBy('created_at', 'desc');

        if ($user) {
            if ($user->hasRole('admin-arsip')) {
                // Admin dapat melihat semua surat
            } else {
                $mailsQuery->where('is_hidden', false);
            }
        } else {
            // Guest: hanya surat public & tidak tersembnyi
            $mailsQuery->where('is_hidden', false)
                       ->whereNotNull('classification_id')
                       ->whereNotNull('letter_type_id')
                       ->whereHas('classification', function ($q) {
                           $q->where('access_level', 'public');
                       });
        }

        $mails = $mailsQuery->take(10)->get();

        // Hitung statistik (aman untuk Guest)
        $startOfMonth = now()->copy()->startOfMonth();
        $endOfMonth = now()->copy()->endOfMonth();

        $stats = [
            'total_all' => Mail::count(),
            'total_incoming' => Mail::where('direction', 'incoming')->count(),
            'total_outgoing' => Mail::where('direction', 'outgoing')->count(),
            'month_all' => Mail::whereBetween('mail_date', [$startOfMonth, $endOfMonth])->count(),
            'month_incoming' => Mail::where('direction', 'incoming')
                                   ->whereBetween('mail_date', [$startOfMonth, $endOfMonth])
                                   ->count(),
            'month_outgoing' => Mail::where('direction', 'outgoing')
                                   ->whereBetween('mail_date', [$startOfMonth, $endOfMonth])
                                   ->count(),
        ];

        return view('arsip.dashboard', compact('mails', 'stats', 'user'));
    }
}