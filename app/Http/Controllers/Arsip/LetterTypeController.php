<?php

namespace App\Http\Controllers\Arsip;

use App\Http\Controllers\Controller;
use App\Models\Arsip\LetterType;
//use App\Models\Arsip\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LetterTypeController extends Controller
{
    public function index(Request $request) // Tambahkan method ini
    {
        // Periksa izin
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola jenis surat.');

        // Ambil semua jenis surat, urutkan berdasarkan waktu input (terbaru duluan)
        $letterTypes = LetterType::orderBy('created_at', 'desc')->get();

        // Kembalikan sebagai JSON untuk AJAX
        return response()->json($letterTypes);
    }
    
    public function store(Request $request)
    {
        // Periksa izin
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola jenis surat.');

        try {
            // Lakukan validasi seperti biasa
            $validated = $request->validate([
                'code' => 'required|string|max:20|unique:letter_types,code',
                'name' => 'required|string|max:255',
            ]);

            // Buat data baru
            $lt = LetterType::create($validated + ['is_default' => false]); // Pastikan is_default=false

            // Jika berhasil, kirim response JSON 201 Created
            return response()->json($lt, 201);

        } catch (ValidationException $e) {
            // !! TANGANI VALIDATION EXCEPTION UNTUK AJAX !!
            // Jika validasi gagal, kirim response JSON 422 Unprocessable Entity
            // dengan daftar errornya.
            return response()->json([
                'message' => 'Data yang diberikan tidak valid.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            // Tangani error lain jika perlu (misal: database error)
            \Log::error('Error storing letter type: '.$e->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan.'], 500);
        }
    }

    public function destroy(Request $request, LetterType $letterType)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola jenis surat.');
        
        \Log::info('Attempting to soft delete letter type', ['id' => $letterType->id, 'name' => $letterType->name, 'is_default' => $letterType->is_default]);
        
        if ($letterType->is_default) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'Tidak dapat menghapus jenis surat default.'], 422);
            }
            return back()->with('error', 'Tidak dapat menghapus jenis surat default.');
        }

        // Simpan nama jenis surat dan set mails menjadi unclassified
        $unclassified = 0;
        if ($letterType->mails()->exists()) {
            $unclassified = \App\Models\Arsip\Mail::where('letter_type_id', $letterType->id)
                ->update([
                    'letter_type_id' => null,
                    'deleted_letter_type_name' => $letterType->name
                ]);
        }

        // Soft delete jenis surat
        $letterType->delete();
        \Log::info('Letter type soft deleted', ['id' => $letterType->id, 'name' => $letterType->name]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Jenis surat berhasil dihapus.',
                'unclassified' => $unclassified
            ], 200);
        }

        $msg = $unclassified > 0
            ? "Jenis surat dihapus. $unclassified surat dijadikan unclassified."
            : 'Jenis surat berhasil dihapus.';
        
        return back()->with('success', $msg);
    }

    public function restore(Request $request, $id)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola jenis surat.');
        
        $letterType = LetterType::withTrashed()->findOrFail($id);
        
        // Restore mails yang menggunakan jenis surat ini
        $restored = \App\Models\Arsip\Mail::whereNull('letter_type_id')
            ->where('deleted_letter_type_name', $letterType->name)
            ->update([
                'letter_type_id' => $letterType->id,
                'deleted_letter_type_name' => null
            ]);

        // Restore jenis surat
        $letterType->restore();
        \Log::info('Letter type restored', ['id' => $letterType->id, 'name' => $letterType->name]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Jenis surat berhasil direstore.',
                'restored' => $restored
            ], 200);
        }

        $msg = $restored > 0
            ? "Jenis surat direstore. $restored surat dikembalikan ke jenis surat ini."
            : 'Jenis surat berhasil direstore.';

        return back()->with('success', $msg);
    }

    public function forceDestroy(Request $request, $id)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola jenis surat.');
        
        $letterType = LetterType::withTrashed()->findOrFail($id);
        
        if ($letterType->is_default) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'Tidak dapat menghapus permanen jenis surat default.'], 422);
            }
            return back()->with('error', 'Tidak dapat menghapus permanen jenis surat default.');
        }

        // Hapus permanen
        $letterType->forceDelete();
        \Log::info('Letter type permanently deleted', ['id' => $id, 'name' => $letterType->name]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Jenis surat berhasil dihapus permanen.'], 200);
        }

        return back()->with('success', 'Jenis surat berhasil dihapus permanen.');
    }

    public function trashed(Request $request)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola jenis surat.');

        $trashedLetterTypes = LetterType::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($trashedLetterTypes);
        }

        return view('arsip.letter_types.trashed', [
            'trashedLetterTypes' => $trashedLetterTypes
        ]);
    }
}
