<?php

namespace App\Http\Controllers\Peminjaman\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna yang relevan untuk modul Peminjaman.
     */
    public function index()
    {
        //Tentukan peran yang relevan untuk modul Peminjaman
        $relevantRoles = ['peminjam', 'admin-peminjaman'];

        //Ambil semua pengguna yang memiliki salah satu dari peran di atas, dan kecualikan admin yang sedang login saat ini.
        $users = User::where('id', '!=', Auth::id())
                     ->whereHas('roles', function ($query) use ($relevantRoles) {
                         $query->whereIn('name', $relevantRoles);
                     })
                     ->get();
        
        return view('peminjaman.admin.users.index', compact('users')); 
    }

    /**
     * Mengubah status admin seorang user.
     */
    public function toggleAdmin(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat mengubah status admin diri sendiri.');
        }

        $roleName = 'admin-peminjaman';

        if ($user->hasRole($roleName)) {
            $user->removeRole($roleName);
            $message = 'Status admin untuk ' . $user->name . ' berhasil dihapus.';
        } else {
            //Sebelum memberikan peran admin, pastikan ia sudah punya peran dasar peminjam
            if (!$user->hasRole('peminjam')) {
                $user->assignRole('peminjam');
            }
            $user->assignRole($roleName);
            $message = 'Status admin untuk ' . $user->name . ' berhasil diberikan.';
        }

        return back()->with('success', $message);
    }
}

