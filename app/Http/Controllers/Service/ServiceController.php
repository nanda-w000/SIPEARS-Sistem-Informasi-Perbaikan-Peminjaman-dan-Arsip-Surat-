<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    // ===================================================
    // METHOD UNTUK PUBLIK (GUEST)
    // ===================================================
    // Menampilkan halaman utama publik (Daftar Status Service)
    public function indexPublic(Request $request)
    {
        $query = Service::query();
        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('registration_number', 'like', '%' . $request->q . '%')
                  ->orWhere('item_name', 'like', '%' . $request->q . '%');
            });
        }
        $services = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('service.public.index', compact('services'));
    }

    // Menampilkan halaman "Detail Barang" dari navbar (daftar sederhana)
    public function barangPublic(Request $request)
    {
        $query = Service::query();
        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('registration_number', 'like', '%' . $request->q . '%')
                  ->orWhere('item_name', 'like', '%' . $request->q . '%');
            });
        }
        $services = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('service.public.barang', compact('services'));
    }

    // Menampilkan halaman detail lengkap (dari tombol "Detail" di tabel)
    public function showPublic(Service $service)
    {
        return view('service.public.show', compact('service'));
    }

    // ===================================================
    // METHOD UNTUK ADMIN
    // ===================================================
    public function indexAdmin(Request $request)
    {
        $query = Service::query();
        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('registration_number', 'like', '%' . $request->q . '%')
                  ->orWhere('item_name', 'like', '%' . $request->q . '%');
            });
        }
        $services = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('service.admin.index', compact('services'));
    }
    
    // Halaman detail untuk admin (menampilkan view yang sama dengan publik)
    public function showAdmin(Service $service)
    {
        return view('service.public.show', compact('service'));
    }

    public function create()
    {
        return view('service.admin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_name'           => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'description_damage'  => 'nullable|string',
            'damage_photo'        => 'nullable|image|max:5120',
        ]);
        if ($request->hasFile('damage_photo')) {
            $path = $request->file('damage_photo')->store('services', 'public');
            $data['damage_photo_path'] = $path;
        }
        $data['started_at'] = now();
        $data['status'] = 'repairing';
        Service::create($data);
        return redirect()->route('service.admin.index')->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('service.admin.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'item_name'           => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'description_damage'  => 'nullable|string',
            'damage_photo'        => 'nullable|image|max:5120',
        ]);
        if ($request->hasFile('damage_photo')) {
            if ($service->damage_photo_path) { Storage::disk('public')->delete($service->damage_photo_path); }
            $path = $request->file('damage_photo')->store('services', 'public');
            $data['damage_photo_path'] = $path;
        }
        $service->update($data);
        return redirect()->route('service.admin.index')->with('success', 'Data service berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->damage_photo_path) { Storage::disk('public')->delete($service->damage_photo_path); }
        if ($service->repaired_photo_path) { Storage::disk('public')->delete($service->repaired_photo_path); }
        $service->delete();
        return redirect()->route('service.admin.index')->with('success', 'Data service berhasil dihapus.');
    }

    public function confirmRepair(Request $request, Service $service)
    {
        $data = $request->validate([
            'description_repair' => 'nullable|string',
            'repaired_photo'     => 'nullable|image|max:5120',
        ]);
        if ($request->hasFile('repaired_photo')) {
            if ($service->repaired_photo_path) { Storage::disk('public')->delete($service->repaired_photo_path); }
            $path = $request->file('repaired_photo')->store('services', 'public');
            $data['repaired_photo_path'] = $path;
        }
        $data['status'] = 'repaired';
        $data['finished_at'] = now();
        $service->update($data);
        return redirect()->route('service.admin.index')->with('success', 'Barang berhasil dikonfirmasi telah diperbaiki.');
    }

    /**
     * Display/serve photo dari storage
     */
    public function viewPhoto($serviceId, $type)
    {
        $service = Service::findOrFail($serviceId);
        
        // Tentukan path berdasarkan type (damage atau repaired)
        $path = $type === 'damage' ? $service->damage_photo_path : $service->repaired_photo_path;
        
        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404, 'Foto tidak ditemukan.');
        }

        $file = Storage::disk('public')->get($path);
        $mimeType = Storage::disk('public')->mimeType($path);

        return response($file, 200)->header('Content-Type', $mimeType);
    }
}

