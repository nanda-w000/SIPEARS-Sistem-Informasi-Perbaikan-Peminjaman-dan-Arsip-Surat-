<?php

namespace App\Http\Controllers\Arsip;

use App\Http\Controllers\Controller;
use App\Models\Arsip\Mail;
use App\Models\Arsip\MailClassification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Arsip\LetterType;
use App\Models\Arsip\WorkUnit;
use App\Http\Controllers\Arsip\AttachmentController;
use Illuminate\Support\Facades\Storage;
use App\Models\Arsip\MailAttachment;
use Illuminate\Database\Eloquent\Builder;

class MailController extends Controller
{
    public function index(Request $request)
    {
        $query = Mail::with(['classification', 'attachments', 'user', 'letterType', 'workUnit', 'targetWorkUnits']);
        $classificationsQuery = MailClassification::withoutTrashed();

        $user = Auth::user();

        $query->visibleTo($user);

        if (!$user || !$user->hasRole('admin-arsip')) {
            $classificationsQuery->where('access_level', 'public');
        }

        $this->applyMailFilters($query, $request);
        // Filter hidden dihapus karena sudah digantikan dengan klasifikasi SR

        // Sorting
        $allowedSort = ['mail_date', 'number', 'title', 'created_at', 'classification'];
        $sortBy = in_array($request->get('sort_by'), $allowedSort) ? $request->get('sort_by') : 'mail_date';
        $sortOrder = $request->get('sort_order') === 'asc' ? 'asc' : 'desc';

        if ($sortBy === 'classification') {
            $query->leftJoin('mail_classifications as mc', 'mails.classification_id', '=', 'mc.id')
                ->select('mails.*')
                ->orderBy('mc.name', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $mails = $query->paginate(20)->withQueryString();

        // Ambil data untuk filter dropdown
        $classifications = $classificationsQuery->orderBy('name')->get();
        $letterTypes = \App\Models\Arsip\LetterType::withoutTrashed()->orderBy('code')->get();

        // Siapkan data statistik
        $stats = [
            'total' => Mail::count(),
            'this_month' => Mail::whereMonth('mail_date', now()->month)->count(),
            'incoming' => Mail::where('direction', 'incoming')->count(),
            'outgoing' => Mail::where('direction', 'outgoing')->count(),
            'important' => Mail::important()->count(),
            // Statistik hidden dihapus karena sudah digantikan dengan klasifikasi SR
        ];

        return view('arsip.mails.index', [
            'mails' => $mails,
            'classifications' => $classifications,
            'letterTypes' => $letterTypes,
            'stats' => $stats,
            'filters' => [
                'direction' => $request->direction,
                'letter_type_id' => $request->letter_type_id,
                'search' => $request->search,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'classification_id' => $request->classification_id,
                'status' => $request->status,
                'sort_by' => $sortBy,
                'sort_order' => $sortOrder,
            ],
        ]);
    }

    public function create()
    {
        //Periksa izin (permission)
        abort_if(!Auth::user()->can('arsip create'), 403, 'Anda tidak punya izin untuk membuat surat.');

        $user = Auth::user();
        
        //Ambil data untuk dropdown 'Klasifikasi' - semua role bisa memilih semua klasifikasi
        // User-arsip bisa menambahkan surat dengan klasifikasi apapun,
        // tapi hanya bisa melihat/mengakses surat dengan klasifikasi public setelah disimpan
        $classifications = MailClassification::withoutTrashed()->orderBy('name')->get();

        //Ambil data untuk dropdown 'Jenis Surat'
        $letterTypes = LetterType::withoutTrashed()->orderBy('code')->get();

        //Ambil daftar Satuan Kerja (untuk tujuan surat khusus admin)
        $workUnits = WorkUnit::orderBy('name')->get();

        //Tampilkan view
        return view('arsip.mails.create', compact('classifications', 'letterTypes', 'workUnits'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        abort_if(!$user->can('arsip create'), 403, 'Anda tidak punya izin untuk membuat surat.');

        $rules = [
            'title' => 'required|string|max:255',
            'number' => 'required|string|max:100|unique:mails,number',
            // !! UBAH VALIDASI FORMAT !!
            'mail_date' => 'required|date_format:Y-m-d', // Sekarang validasi format Y-m-d
            'direction' => 'required|in:incoming,outgoing',
            'classification_id' => 'nullable|exists:mail_classifications,id',
            'letter_type_id' => 'nullable|exists:letter_types,id',
            'sender' => 'nullable|string|max:255',
            'recipient' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'attachments' => 'required|array|max:5',
            'attachments.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:5120',
        ];

        if ($user->hasRole('admin-arsip')) {
            $rules['work_unit_target_id'] = 'required|exists:work_units,id';
        }

        $validated = $request->validate($rules);

        $targetAll = !$user->hasRole('admin-arsip');
        $targetWorkUnitId = $user->hasRole('admin-arsip') ? $request->input('work_unit_target_id') : null;

        // !! HAPUS KONVERSI CARBON, BUAT OBJEK LANGSUNG !!
        // $mailData = $validated;
        // unset($mailData['mail_date']);
        // $mail = new Mail($mailData);
        // $mail->mail_date = \Carbon\Carbon::createFromFormat('d/m/Y', $validated['mail_date'])->format('Y-m-d');

        // Buat objek Mail langsung DENGAN tanggal (karena format sudah Y-m-d)
        $mail = new Mail($validated);

        // Atur sisa properti
        $mail->user_id = $user->id;
        $mail->work_unit_id = $user->work_unit_id;
        $mail->is_important = $request->has('is_important');
        $mail->target_all_work_units = $targetAll;
        // is_hidden tidak lagi digunakan, fungsi digantikan dengan klasifikasi SR
        $mail->is_hidden = false;

        $mail->save(); // Simpan

        if ($request->hasFile('attachments')) {
            $this->uploadAttachments($mail, $request->file('attachments'));
        }

        if ($user->hasRole('admin-arsip')) {
            $mail->targetWorkUnits()->sync([$targetWorkUnitId]);
        } else {
            $mail->targetWorkUnits()->detach();
        }

        return redirect()->route('arsip.mails.index')->with('success', 'Surat baru berhasil ditambahkan.');
    }

    public function edit(Mail $mail)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->can('arsip edit'), 403, 'Anda tidak punya izin untuk mengubah surat.');

        $mail->load('targetWorkUnits');

        $classifications = MailClassification::withoutTrashed()->orderBy('name')->get();
        $letterTypes = LetterType::withoutTrashed()->orderBy('code')->get();
        $workUnits = WorkUnit::orderBy('name')->get();

        return view('arsip.mails.edit', compact('mail', 'classifications', 'letterTypes', 'workUnits'));
    }

    public function update(Request $request, Mail $mail)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->can('arsip edit'), 403, 'Anda tidak punya izin untuk mengubah surat.');

        $rules = [
            'title' => 'required|string|max:255',
            'number' => 'required|string|max:100|unique:mails,number,' . $mail->id,
            'mail_date' => 'required|date_format:Y-m-d',
            'direction' => 'required|in:incoming,outgoing',
            'classification_id' => 'nullable|exists:mail_classifications,id',
            'letter_type_id' => 'nullable|exists:letter_types,id',
            'sender' => 'nullable|string|max:255',
            'recipient' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
        ];

        if ($user->hasRole('admin-arsip')) {
            $rules['work_unit_target_id'] = 'required|exists:work_units,id';
        }

        $validated = $request->validate($rules);

        $targetAll = !$user->hasRole('admin-arsip') ? $mail->target_all_work_units : false;
        $targetWorkUnitId = $user->hasRole('admin-arsip') ? $request->input('work_unit_target_id') : null;

        $mail->fill($validated);
        $mail->is_important = $request->has('is_important');
        $mail->target_all_work_units = $targetAll;
        $mail->save();

        if ($user->hasRole('admin-arsip')) {
            $mail->targetWorkUnits()->sync([$targetWorkUnitId]);
        }

        return redirect()->route('arsip.mails.show', $mail)->with('success', 'Surat berhasil diperbarui.');
    }

    public function show(Mail $mail)
    {
        $user = Auth::user();
        $accessLevel = optional($mail->classification)->access_level;

        if (!$user) {
            return redirect()->back()->with('error_guest', 'Guest Tidak Dapat Mengakses Detail Surat, Harap Login Terlebih Dahulu!');
        }

        if (!$user->hasRole('admin-arsip')) {
            $hasAccess = $mail->target_all_work_units;

            if (!$hasAccess && $user->work_unit_id) {
                $hasAccess = $mail->targetWorkUnits()
                    ->where('work_unit_id', $user->work_unit_id)
                    ->exists();
            }

            if (!$hasAccess) {
                return redirect()->back()->with('error', 'Surat ini tidak ditujukan untuk Satuan Kerja Anda.');
            }

            if ($mail->is_hidden) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses ke surat tersembunyi.');
            }

            if ($mail->isUnclassifiedClassification() || $mail->isUnclassifiedLetterType()) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses ke surat unclassified.');
            }

            if ($accessLevel !== 'public') {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses ke klasifikasi ini.');
            }
        }

        return view('arsip.mails.show', compact('mail'));
    }

    public function destroy(Mail $mail)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->hasRole('admin-arsip'), 403);

        $mail->delete();

        return redirect()->route('arsip.mails.index')
            ->with('success', 'Surat dipindahkan ke Trash.');
    }

    public function bulkDestroy(Request $request)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->hasRole('admin-arsip'), 403);

        $data = $request->validate([
            'mail_ids' => 'required|array|min:1',
            'mail_ids.*' => 'integer|exists:mails,id',
        ]);

        $deleted = Mail::whereIn('id', $data['mail_ids'])->delete();

        return back()->with('success', $deleted . ' surat dipindahkan ke Trash.');
    }

    public function restore($id)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->hasRole('admin-arsip'), 403);

        $mail = Mail::onlyTrashed()->findOrFail($id);
        $mail->restore();

        return redirect()->route('arsip.mails.index')
            ->with('success', 'Surat berhasil dipulihkan.');
    }

    public function trashed()
    {
        $user = Auth::user();
        abort_if(!$user || !$user->hasRole('admin-arsip'), 403);

        $mails = Mail::onlyTrashed()->paginate(20);
        return view('arsip.mails.trashed', compact('mails'));
    }

    public function bulkRestore(Request $request)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->hasRole('admin-arsip'), 403);

        $data = $request->validate([
            'mail_ids' => 'required|array|min:1',
            'mail_ids.*' => 'integer|exists:mails,id',
        ]);

        $restored = Mail::onlyTrashed()->whereIn('id', $data['mail_ids'])->restore();

        return back()->with('success', $restored . ' surat berhasil dipulihkan.');
    }

    /**
     * Permanently delete a soft-deleted mail and its attachments.
     */
    public function forceDelete($id)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->hasRole('admin-arsip'), 403);

        $mail = Mail::onlyTrashed()->with('attachments')->findOrFail($id);

        foreach ($mail->attachments as $att) {
            $this->deleteAttachment($att->filename);
        }
        $mail->attachments()->delete();
        $mail->forceDelete();

        return redirect()->route('arsip.mails.trashed')
            ->with('success', 'Surat dihapus permanen.');
    }

    public function bulkForceDelete(Request $request)
    {
        $user = Auth::user();
        abort_if(!$user || !$user->hasRole('admin-arsip'), 403);

        $data = $request->validate([
            'mail_ids' => 'required|array|min:1',
            'mail_ids.*' => 'integer|exists:mails,id',
        ]);

        $mails = Mail::onlyTrashed()->with('attachments')->whereIn('id', $data['mail_ids'])->get();
        $deletedCount = 0;

        foreach ($mails as $mail) {
            foreach ($mail->attachments as $attachment) {
                $this->deleteAttachment($attachment->filename);
            }
            $mail->attachments()->delete();
            $mail->forceDelete();
            $deletedCount++;
        }

        return back()->with('success', $deletedCount . ' surat dihapus permanen.');
    }

    /**
     * Export filtered mails to CSV.
     */
    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        abort_if(!$user, 403, 'Akses ditolak.');

        $mailsQuery = Mail::with(['classification', 'letterType', 'workUnit'])
            ->visibleTo($user);

        $this->applyMailFilters($mailsQuery, $request);

        $mails = $mailsQuery->orderBy('mail_date', 'desc')->get();

        $fileName = 'export_surat_' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Tanggal Surat', 'Nomor Surat', 'Judul', 'Arah', 'Klasifikasi', 'Jenis Surat', 'Satuan Kerja'];

        $callback = function () use ($mails, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($mails as $mail) {
                fputcsv($file, [
                    optional($mail->mail_date)->format('Y-m-d'),
                    $mail->number,
                    $mail->title,
                    $mail->direction,
                    optional($mail->classification)->name,
                    optional($mail->letterType)->name,
                    optional($mail->workUnit)->name,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Print view of filtered mails.
     */
    public function print(Request $request)
    {
        $user = Auth::user();

        // Pastikan user sudah login
        abort_if(!$user, 403, 'Akses ditolak.');

        // Mulai query dasar
        $mailsQuery = Mail::with(['classification', 'letterType', 'workUnit'])
            ->visibleTo($user);

        // 2. Terapkan filter dari request (pencarian, tanggal, dll.)
        $this->applyMailFilters($mailsQuery, $request);
        // Filter hidden dihapus karena sudah digantikan dengan klasifikasi SR

        // 3. Ambil hasil akhir
        $mails = $mailsQuery->orderBy('mail_date', 'desc')->get();

        // 4. Tampilkan view (menggunakan path yang konsisten)
        return view('arsip.mails.print', compact('mails'));
    }

    /**
     * Terapkan filter surat yang konsisten untuk index, print, dan export.
     */
    private function applyMailFilters(Builder $query, Request $request): void
    {
        $direction = $request->direction;
        $search = $request->search;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $status = $request->status;
        $classificationFilter = $request->input('classification_id');
        $letterTypeFilter = $request->input('letter_type_id');

        $query->when($direction, function (Builder $q) use ($direction) {
                return $q->direction($direction);
            })
            ->when($letterTypeFilter && $letterTypeFilter !== '__unclassified__', function (Builder $q) use ($letterTypeFilter) {
                return $q->where('letter_type_id', $letterTypeFilter);
            })
            ->when($search, function (Builder $q) use ($search) {
                return $q->search($search);
            })
            ->when($startDate && $endDate, function (Builder $q) use ($startDate, $endDate) {
                return $q->whereBetween('mail_date', [$startDate, $endDate]);
            })
            ->when($classificationFilter && $classificationFilter !== '__unclassified__', function (Builder $q) use ($classificationFilter) {
                return $q->where('classification_id', $classificationFilter);
            })
            ->when($status === 'important', function (Builder $q) {
                return $q->important();
            });

        if ($letterTypeFilter === '__unclassified__') {
            $query->whereNull('letter_type_id');
        }

        if ($classificationFilter === '__unclassified__') {
            $query->whereNull('classification_id');
        }
    }

    /**
     * Upload attachments for a mail and create DB records.
     * Files are stored in local storage under private path per mail.
     */
    private function uploadAttachments(Mail $mail, array $files): void
    {
        foreach ($files as $file) {
            if (!$file->isValid()) { continue; }
            $dir = "private/arsip/mails/{$mail->id}";
            $path = $file->store($dir, 'local');

            MailAttachment::create([
                'mail_id'            => $mail->id,
                'filename'           => $path,
                'original_filename'  => $file->getClientOriginalName(),
                'mime_type'          => $file->getMimeType(),
                'file_size'          => $file->getSize(),
            ]);
        }
    }

    /** Delete a stored attachment path from local storage. */
    private function deleteAttachment(string $path): void
    {
        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }
}