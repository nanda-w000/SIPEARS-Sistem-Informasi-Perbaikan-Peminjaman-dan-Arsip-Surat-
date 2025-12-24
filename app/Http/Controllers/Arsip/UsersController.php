<?php

namespace App\Http\Controllers\Arsip;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use App\Models\Arsip\WorkUnit;

class UsersController extends Controller
{
    private const ADMIN_NO_WORK_UNIT_VALUE = '__admin_no_work_unit__';

    public function index()
    {
        abort_if(!Auth::user()->hasRole('admin-arsip'), 403);

        $arsipRoles = ['admin-arsip', 'user-arsip'];

        $users = User::role($arsipRoles) // 1. Ambil user dengan peran arsip saja
                     ->with('workUnit')
                     ->orderBy('name')
                     ->paginate(20);

        //Hitung statistik di sini agar lebih efisien
        $stats = [
            'total' => $users->total(),
            'admin' => User::role('admin-arsip')->count(),
            'user'  => User::role('user-arsip')->count(),
        ];
        
        return view('arsip.users.index', [
            'users' => $users,
            'stats' => $stats,
        ]);
    }

    public function create()
    {
        abort_if(!Auth::user()->hasRole('admin-arsip'), 403);

        $workUnits = WorkUnit::orderBy('name')->get();

        return view('arsip.users.create', [
            'workUnits' => $workUnits,
            'adminNoWorkUnitValue' => self::ADMIN_NO_WORK_UNIT_VALUE,
        ]);
    }

    public function store(Request $request)
    {
        abort_if(!Auth::user()->hasRole('admin-arsip'), 403);

        $canSkipWorkUnit = $this->prepareWorkUnitInput($request);
        $workUnitRule = ($canSkipWorkUnit ? 'nullable' : 'required') . '|exists:work_units,id';

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nrp' => 'required|string|regex:/^\d+$/|max:25|unique:users,nrp',
            'work_unit_mode' => 'required|in:regular,admin',
            'work_unit_id' => $workUnitRule,
            'password' => 'required|string|min:6',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $profilePhotoPath = null;
        if ($request->hasFile('profile_photo')) {
            $profilePhotoPath = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'nrp' => $validated['nrp'],
            'work_unit_id' => $validated['work_unit_id'] ?? null,
            'password' => $validated['password'], // Di-hash otomatis oleh model
            'profile_photo_path' => $profilePhotoPath,
        ]);

        // Berikan peran default 'user-arsip'
        $user->assignRole('user-arsip');

        return redirect()->route('arsip.users.index')->with('success', 'User berhasil dibuat');
    }

    public function edit(User $user)
    {
        abort_if(!Auth::user()->hasRole('admin-arsip'), 403);

        $workUnits = WorkUnit::orderBy('name')->get();

        return view('arsip.users.edit', [
            'user' => $user,
            'workUnits' => $workUnits,
            'adminNoWorkUnitValue' => self::ADMIN_NO_WORK_UNIT_VALUE,
        ]);
    }

    public function update(Request $request, User $user)
    {
        abort_if(!Auth::user()->hasRole('admin-arsip'), 403);

        $canSkipWorkUnit = $this->prepareWorkUnitInput($request);
        $workUnitRule = ($canSkipWorkUnit ? 'nullable' : 'required') . '|exists:work_units,id';

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nrp' => 'required|string|regex:/^\d+$/|max:25|unique:users,nrp,' . $user->id,
            'work_unit_mode' => 'required|in:regular,admin',
            'work_unit_id' => $workUnitRule,
            'password' => 'nullable|string|min:6',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $data = [
            'name' => $validated['name'],
            'nrp' => $validated['nrp'],
            'work_unit_id' => $validated['work_unit_id'] ?? null,
        ];
        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        if ($request->hasFile('profile_photo')) {
            $profilePhotoPath = $request->file('profile_photo')->store('profile-photos', 'public');

            if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            $data['profile_photo_path'] = $profilePhotoPath;
        }
        $user->update($data);

        return redirect()->route('arsip.users.index')->with('success', 'User berhasil diperbarui');
    }

    private function prepareWorkUnitInput(Request $request): bool
    {
        $selectedValue = $request->input('work_unit_id');
        $mode = $request->input('work_unit_mode');

        $isAdminMode = $selectedValue === self::ADMIN_NO_WORK_UNIT_VALUE || $mode === 'admin';

        if ($isAdminMode) {
            $request->merge([
                'work_unit_mode' => 'admin',
                'work_unit_id' => null,
            ]);
            return true;
        }

        $request->merge(['work_unit_mode' => 'regular']);
        return false;
    }

    public function destroy(User $user)
    {
        abort_if(!Auth::user()->hasRole('admin-arsip'), 403);
        
        if ($user->hasRole('admin-arsip') && User::role('admin-arsip')->count() <= 1) {
            return redirect()->route('arsip.users.index')->with('error', 'Setidaknya harus ada satu admin tersisa.');
        }
        $user->delete();
        return redirect()->route('arsip.users.index')->with('success', 'User berhasil dihapus');
    }

    public function promote(User $user)
    {
        abort_if(!Auth::user()->hasRole('admin-arsip'), 403);
        
        if ($user->hasRole('admin-arsip')) {
            return redirect()->route('arsip.users.index')->with('info', 'User sudah menjadi admin.');
        }
        // Hapus peran lama, berikan peran baru
        $user->syncRoles(['co-admin-arsip']);
        return redirect()->route('arsip.users.index')->with('success', 'User berhasil dipromosikan menjadi co-admin');
    }

    public function demote(User $user)
    {
        abort_if(!Auth::user()->hasRole('admin-arsip'), 403);

        if ($user->hasRole('admin-arsip') && User::role('admin-arsip')->count() <= 1) {
            return redirect()->route('arsip.users.index')->with('error', 'Setidaknya harus ada satu admin tersisa.');
        }
        // Hapus peran lama, berikan peran baru
        $user->syncRoles(['user-arsip']);
        return redirect()->route('arsip.users.index')->with('success', 'User berhasil di-demote menjadi user');
    }

    public function photo(User $user)
    {
        abort_if(!Auth::check(), 403);

        if (!$user->profile_photo_path) {
            abort(404, 'Foto tidak tersedia.');
        }

        if (!Storage::disk('public')->exists($user->profile_photo_path)) {
            abort(404, 'File foto tidak ditemukan.');
        }

        $file = Storage::disk('public')->get($user->profile_photo_path);
        $mime = Storage::disk('public')->mimeType($user->profile_photo_path) ?? 'image/png';

        return response($file, 200)->header('Content-Type', $mime);
    }
}