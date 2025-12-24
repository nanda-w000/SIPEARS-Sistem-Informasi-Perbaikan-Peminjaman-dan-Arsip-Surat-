<?php

namespace App\Http\Controllers\Peminjaman;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman\Peminjaman;
use App\Models\Peminjaman\Barang;
use App\Models\Peminjaman\DetailPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');
        
        $query = Peminjaman::with(['user', 'detailPeminjaman.barang']);
        
        // Hanya filter jika parameter month dan year ada (user submit filter)
        if ($month && $year) {
            $query->whereYear('tanggal_peminjaman', $year)
                  ->whereMonth('tanggal_peminjaman', $month);
        }
        
        if (!Auth::user()->hasRole('admin-peminjaman')) {
            $query->where('user_id', Auth::id());
        }
        
        $peminjaman = $query->orderBy('tanggal_peminjaman', 'desc')->paginate(20)->withQueryString();
        
        // Set default untuk select option jika belum ada
        if (!$month) $month = date('m');
        if (!$year) $year = date('Y');
        
        return view('peminjaman.index', compact('peminjaman', 'month', 'year'));
    }

    public function create()
    {
        $hasPendingLoan = Peminjaman::where('user_id', Auth::id())->whereNull('tanggal_pengembalian')->exists();
        if ($hasPendingLoan && !Auth::user()->hasRole('admin-peminjaman')) {
            return redirect()->route('peminjaman.index')->with('error', 'Anda tidak bisa meminjam barang baru karena masih ada peminjaman yang belum dikembalikan/dikonfirmasi.');
        }
        $barangs = Barang::where('jumlah', '>', 0)->get();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|array', 'barang_id.*' => 'required|exists:barangs,id',
            'jumlah_pinjam' => 'required|array', 'jumlah_pinjam.*' => 'required|integer|min:1',
            'tanggal_peminjaman' => 'required|date',
            'yang_meminjamkan' => 'nullable|string|max:255',
            'mengetahui' => 'nullable|string|max:255',
            'yang_meminjamkan_nama' => 'nullable|string|max:255',
            'yang_meminjamkan_pangkat' => 'nullable|string|max:255',
            'yang_meminjamkan_nrp' => 'nullable|string|max:255',
            'mengetahui_nama' => 'nullable|string|max:255',
            'mengetahui_pangkat' => 'nullable|string|max:255',
            'mengetahui_nrp' => 'nullable|string|max:255',
        ]);
        
        $hasPendingLoan = Peminjaman::where('user_id', Auth::id())->whereNull('tanggal_pengembalian')->exists();
        if ($hasPendingLoan && !Auth::user()->hasRole('admin-peminjaman')) {
            return back()->with('error', 'Gagal: Anda masih memiliki peminjaman yang belum selesai.')->withInput();
        }

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(), 
                'tanggal_peminjaman' => $request->tanggal_peminjaman, 
                'status' => 'dipinjam',
                'yang_meminjamkan' => $request->yang_meminjamkan ?? 'Paurduknis',
                'mengetahui' => $request->mengetahui ?? 'Kainfolahta Kodiklat',
                'yang_meminjamkan_nama' => $request->yang_meminjamkan_nama,
                'yang_meminjamkan_pangkat' => $request->yang_meminjamkan_pangkat,
                'yang_meminjamkan_nrp' => $request->yang_meminjamkan_nrp,
                'mengetahui_nama' => $request->mengetahui_nama,
                'mengetahui_pangkat' => $request->mengetahui_pangkat,
                'mengetahui_nrp' => $request->mengetahui_nrp,
            ]);

            foreach ($request->barang_id as $key => $barangId) {
                $barang = Barang::find($barangId);
                $jumlahPinjam = $request->jumlah_pinjam[$key];

                if ($barang->jumlah < $jumlahPinjam) {
                    throw new \Exception('Stok untuk barang "' . $barang->nama_barang . '" tidak mencukupi.');
                }

                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'barang_id' => $barangId,
                    'nama_barang_history' => $barang->nama_barang,
                    'jumlah_pinjam' => $jumlahPinjam,
                ]);

                $barang->decrement('jumlah', $jumlahPinjam);
            }

            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dipinjam.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal meminjam barang: ' . $e->getMessage())->withInput();
        }
    }
    
    public function confirmReturn(Peminjaman $peminjaman)
    {
        DB::beginTransaction();
        try {
            $peminjaman->update(['tanggal_pengembalian' => now(), 'status' => 'dikembalikan', 'admin_confirmed_return' => true,]);
            foreach ($peminjaman->detailPeminjaman as $detail) {
                if ($detail->barang) {
                    $detail->barang->increment('jumlah', $detail->jumlah_pinjam);
                }
            }
            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Pengembalian barang berhasil dikonfirmasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('peminjaman.index')->with('error', 'Gagal mengkonfirmasi pengembalian: ' . $e->getMessage());
        }
    }
    
    public function surat(Peminjaman $peminjaman)
    {
        if (Auth::user()->hasRole('admin-peminjaman') || Auth::id() === $peminjaman->user_id) {
            $peminjaman->load('user', 'detailPeminjaman.barang');
            return view('peminjaman.cetak.surat', compact('peminjaman'));
        }
        abort(403, 'AKSES DITOLAK');
    }
}
