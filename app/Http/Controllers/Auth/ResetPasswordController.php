<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Get the post reset redirect path based on user role.
     */
    protected function redirectPath()
    {
        $user = auth()->user();
        
        if (!$user) {
            return $this->redirectTo;
        }

        // Determine redirect based on user role
        $roleRedirects = [
            'admin-peminjaman' => route('peminjaman.index'),
            'peminjam'         => route('peminjaman.index'),
            'admin-service'    => route('service.admin.index'),
            'admin-arsip'      => route('arsip.dashboard'),
            'co-admin-arsip'   => route('arsip.dashboard'),
            'user-arsip'       => route('arsip.dashboard'),
        ];

        foreach ($roleRedirects as $role => $route) {
            if ($user->hasRole($role)) {
                return $route;
            }
        }

        return $this->redirectTo;
    }
}
