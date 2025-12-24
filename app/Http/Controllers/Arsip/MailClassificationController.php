<?php

namespace App\Http\Controllers\Arsip;

use App\Http\Controllers\Controller;
use App\Models\Arsip\MailClassification;
use App\Models\Arsip\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MailClassificationController extends Controller
{
    public function index(Request $request) // Tambahkan Request $request
    {
        // Tetap periksa izin
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola klasifikasi surat.');

        // Ambil semua klasifikasi, urutkan berdasarkan waktu input (terbaru duluan)
        $classifications = MailClassification::orderBy('created_at', 'desc')->get();

        // Kembalikan sebagai JSON untuk AJAX
        return response()->json($classifications);
    }

    public function store(Request $request)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola klasifikasi surat.');

        $request->validate([
            'code' => 'required|string|max:10|unique:mail_classifications,code',
            'name' => 'required|string|max:255',
            'access_level' => 'required|in:public,restricted',
        ]);

        $classification = MailClassification::create([
            'code' => $request->code,
            'name' => $request->name,
            'access_level' => $request->access_level,
        ]);

        // If AJAX/JSON request, return JSON payload
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'id' => $classification->id,
                'code' => $classification->code,
                'name' => $classification->name,
                'access_level' => $classification->access_level,
            ], 201);
        }

        // If coming from another page (e.g., Tambah Surat), go back there
        if ($request->filled('from')) {
            return redirect()->back()
                ->with('success', 'Classification created successfully.')
                ->with('created_id', $classification->id)
                ->with('created_code', $classification->code)
                ->with('created_name', $classification->name);
        }

        return redirect()->route('mail-classifications.index')->with('success', 'Classification created successfully.');
    }

    public function destroy(Request $request, MailClassification $mailClassification)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola klasifikasi surat.');
        
        \Log::info('Attempting to soft delete classification', ['id' => $mailClassification->id, 'name' => $mailClassification->name, 'is_default' => $mailClassification->is_default]);
        
        if ($mailClassification->is_default) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'Tidak dapat menghapus klasifikasi default.'], 422);
            }
            return back()->with('error', 'Tidak dapat menghapus klasifikasi default.');
        }

        // Simpan nama klasifikasi dan set mails menjadi unclassified
        $unclassified = 0;
        if ($mailClassification->mails()->exists()) {
            $unclassified = Mail::where('classification_id', $mailClassification->id)
                ->update([
                    'classification_id' => null,
                    'deleted_classification_name' => $mailClassification->name
                ]);
        }

        // Soft delete klasifikasi
        $mailClassification->delete();
        \Log::info('Classification soft deleted', ['id' => $mailClassification->id, 'name' => $mailClassification->name]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Klasifikasi berhasil dihapus.',
                'unclassified' => $unclassified
            ], 200);
        }
        
        $msg = $unclassified > 0
            ? "Klasifikasi dihapus. $unclassified surat dijadikan unclassified."
            : 'Klasifikasi berhasil dihapus.';
        
        return back()->with('success', $msg);
    }

    public function restore(Request $request, $id)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola klasifikasi surat.');
        
        $mailClassification = MailClassification::withTrashed()->findOrFail($id);
        
        // Restore mails yang menggunakan klasifikasi ini
        $restored = Mail::whereNull('classification_id')
            ->where('deleted_classification_name', $mailClassification->name)
            ->update([
                'classification_id' => $mailClassification->id,
                'deleted_classification_name' => null
            ]);

        // Restore klasifikasi
        $mailClassification->restore();
        \Log::info('Classification restored', ['id' => $mailClassification->id, 'name' => $mailClassification->name]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Klasifikasi berhasil direstore.',
                'restored' => $restored
            ], 200);
        }

        $msg = $restored > 0
            ? "Klasifikasi direstore. $restored surat dikembalikan ke klasifikasi ini."
            : 'Klasifikasi berhasil direstore.';

        return back()->with('success', $msg);
    }

    public function forceDestroy(Request $request, $id)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola klasifikasi surat.');
        
        $mailClassification = MailClassification::withTrashed()->findOrFail($id);
        
        if ($mailClassification->is_default) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'Tidak dapat menghapus permanen klasifikasi default.'], 422);
            }
            return back()->with('error', 'Tidak dapat menghapus permanen klasifikasi default.');
        }

        // Hapus permanen
        $mailClassification->forceDelete();
        \Log::info('Classification permanently deleted', ['id' => $id, 'name' => $mailClassification->name]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Klasifikasi berhasil dihapus permanen.'], 200);
        }

        return back()->with('success', 'Klasifikasi berhasil dihapus permanen.');
    }

    public function trashed(Request $request)
    {
        abort_if(!Auth::user()->can('arsip manage types'), 403, 'Anda tidak punya izin untuk mengelola klasifikasi surat.');

        $trashedClassifications = MailClassification::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($trashedClassifications);
        }

        return view('arsip.classifications.trashed', [
            'trashedClassifications' => $trashedClassifications
        ]);
    }
}