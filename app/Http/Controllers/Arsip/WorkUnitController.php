<?php

namespace App\Http\Controllers\Arsip;

use App\Http\Controllers\Controller;
use App\Models\Arsip\WorkUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WorkUnitController extends Controller
{
    protected function authorizeAdmin(): void
    {
        abort_if(!Auth::user()?->hasRole('admin-arsip'), 403);
    }

    public function index(): View
    {
        $this->authorizeAdmin();

        $workUnits = WorkUnit::orderBy('name')->get();

        return view('arsip.work-units.index', compact('workUnits'));
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('arsip.work-units.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:work_units,name',
        ]);

        WorkUnit::create($validated);

        return redirect()
            ->route('arsip.work-units.index')
            ->with('success', 'Satuan Kerja berhasil ditambahkan.');
    }

    public function edit(WorkUnit $workUnit): View
    {
        $this->authorizeAdmin();

        return view('arsip.work-units.edit', compact('workUnit'));
    }

    public function update(Request $request, WorkUnit $workUnit): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:work_units,name,' . $workUnit->id,
        ]);

        $workUnit->update($validated);

        return redirect()
            ->route('arsip.work-units.index')
            ->with('success', 'Satuan Kerja berhasil diperbarui.');
    }

    public function destroy(WorkUnit $workUnit): RedirectResponse
    {
        $this->authorizeAdmin();

        if ($workUnit->users()->exists()) {
            return redirect()
                ->route('arsip.work-units.index')
                ->with('error', 'Tidak dapat menghapus Satuan Kerja yang masih digunakan oleh user.');
        }

        $workUnit->delete();

        return redirect()
            ->route('arsip.work-units.index')
            ->with('success', 'Satuan Kerja berhasil dihapus.');
    }
}
