<?php

namespace App\Models\Peminjaman;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
use HasFactory;

//    protected $table = 'barang';
    protected $guarded = [];
    protected $fillable = ['nama_barang', 'jumlah'];


    /**
     * Get the peminjaman records for the barang.
     */
     public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }
}
