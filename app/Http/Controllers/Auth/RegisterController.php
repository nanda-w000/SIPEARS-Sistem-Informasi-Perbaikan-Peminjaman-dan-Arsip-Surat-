<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;


class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
        protected $redirectTo = '/peminjaman';
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        //Dapatkan modul dari data tersembunyi
        $module = $data['module'] ?? 'peminjaman'; 
        
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        //Tambahkan Validasi Spesifik Modul
        if ($module === 'peminjaman') {
            $rules['nrp'] = ['required', 'string', 'max:25', 'unique:users'];
            $rules['pangkat'] = ['required', 'string', 'max:50'];
        }
        // ... (Tambahkan aturan untuk Service dan Arsip di sini)

        return Validator::make($data, $rules);
    }
    
    protected function create(array $data)
    {
        $module = $data['module'] ?? 'peminjaman'; 
        
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            //Tambahkan field spesifik modul (jika ada)
            'nrp' => $data['nrp'] ?? null,
            'pangkat' => $data['pangkat'] ?? null,
            // ... (NIP, No. Karyawan, dll.)
        ]);
        
        // 3. Tentukan Peran (Role)
        $roleName = 'peminjam'; // Peran default
        /* // JIka Service dan Arsip butuh peran default berbeda:
        if ($module === 'service') {
             $roleName = 'service-user';
        } elseif ($module === 'arsip') {
             $roleName = 'arsip-user';
        }
        */

        $user->assignRole($roleName); 
        
        return $user;
    }

     public function showRegistrationForm(Request $request)
    {
        //Mendapatkan segmen URL (misal: 'peminjaman', 'service', 'arsip')
        $module = $request->segment(2); 

        //Tentukan view yang akan dimuat berdasarkan modul
        $view = 'auth.register-peminjaman'; // Default ke peminjaman

        if ($module === 'service') {
            $view = 'auth.register-service';
        } elseif ($module === 'arsip') {
            $view = 'auth.register-arsip';
        }

        return view($view);
    }
}
