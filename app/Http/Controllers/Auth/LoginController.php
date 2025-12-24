<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except(['logout', 'showLoginForm']);
    }

    /**
     * Menentukan kolom mana yang akan digunakan untuk login berdasarkan modul.
     */
    public function username()
    {
        $module = session('login_module', 'peminjaman'); // Default ke peminjaman
        return $this->getLoginFieldForModule($module);
    }

    /**
     * Menampilkan form login yang sesuai dengan modul.
     */
    public function showLoginForm(Request $request)
    {
        $alreadyAuthenticated = false;

        if (Auth::check()) {
            $redirect = $this->determineRedirectRoute(Auth::user());
            if ($redirect) {
                $alreadyAuthenticated = true;
                session()->flash('already_logged_in_redirect', $redirect);
            } else {
                Auth::logout();
                return redirect()->route('landing')->with('error', 'Sesi login tidak valid. Silakan login kembali.');
            }
        }

        $module = $request->input('module', 'peminjaman');
        session(['login_module' => $module]);

        $loginField = $this->getLoginFieldForModule($module);

        $loginLabel = $loginField === 'email' ? 'Email Address' : 'NRP/NIP';

        // PERBAIKAN DI SINI: Pilih view berdasarkan modul
        $viewName = match ($module) {
            'arsip' => 'arsip.login', // Jika modul arsip, gunakan view arsip.login
            default => 'auth.login',  // Untuk modul lain, gunakan auth.login
        };

        return view($viewName, [
            'module' => $module,
            'loginField' => $loginField,
            'loginLabel' => $loginLabel,
            'alreadyAuthenticated' => $alreadyAuthenticated,
            'alreadyAuthenticatedRedirect' => session('already_logged_in_redirect'),
        ]);
    }

    /**
     * Helper function untuk memetakan modul ke kolom database.
     */
    private function getLoginFieldForModule(string $module): string
    {
        return match ($module) {
            'peminjaman', 'arsip' => 'nrp', // Peminjaman & Arsip pakai NRP
            'service' => 'nip',
            default => 'email',
        };
    }

    /**
     * Mengarahkan pengguna setelah login berhasil berdasarkan peran.
     */
    protected function authenticated(Request $request, $user)
    {
        // Hapus session 'url.intended' yang mungkin tersimpan dari akses sebelumnya
        // Ini mencegah redirect ke halaman yang sebelumnya diakses sebelum login
        $request->session()->forget('url.intended');
        
        if ($redirect = $this->determineRedirectRoute($user)) {
            $request->session()->forget('login_module');
            return redirect($redirect);
        }
        
        // Jika tidak punya peran yang cocok, logout dan kembalikan ke landing
        $request->session()->forget('login_module');
        auth()->logout();
        return redirect()->route('landing')->with('error', 'Anda tidak memiliki hak akses yang sesuai.');
    }

    private function determineRedirectRoute($user): ?string
    {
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

        return null;
    }
}