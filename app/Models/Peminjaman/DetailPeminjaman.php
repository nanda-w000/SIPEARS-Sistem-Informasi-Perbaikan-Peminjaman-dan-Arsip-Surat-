<?php

namespace App\Models\Peminjaman;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     */
    protected $table = 'detail_peminjamans';

    /**
     * Atribut yang boleh diisi secara massal.
     */
    protected $fillable = [
        'peminjaman_id',
        'barang_id',
        'nama_barang_history',
        'jumlah_pinjam',
    ];

    /**
     * Relasi ke model Peminjaman.
     */
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    /**
     * Relasi ke model Barang.
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}