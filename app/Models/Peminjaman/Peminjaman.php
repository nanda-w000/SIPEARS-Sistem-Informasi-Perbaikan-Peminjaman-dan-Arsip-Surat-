<?php

namespace App\Models\Peminjaman;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'status',
        'user_confirmed_return',
        'admin_confirmed_return',
        'yang_meminjamkan',
        'mengetahui',
        'yang_meminjamkan_nama',
        'yang_meminjamkan_pangkat',
        'yang_meminjamkan_nrp',
        'mengetahui_nama',
        'mengetahui_pangkat',
        'mengetahui_nrp',
    ];

    /**
     * Relasi ke model User (peminjam).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * PERBAIKAN UTAMA: Relasi ke detail peminjaman.
     * Satu Peminjaman 'memiliki banyak' DetailPeminjaman.
     */
    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }
}

