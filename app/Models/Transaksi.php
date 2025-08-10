<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'siswa_id',
        'total',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * KUNCI PERBAIKAN:
     * Kita secara eksplisit memberitahu Laravel:
     * "Hubungkan model ini ke TransaksiDetail melalui kolom 'transaksi_id' di tabel lain,
     * yang merujuk ke kolom 'id' di tabel ini (transaksi)."
     */
    public function details()
    {
        return $this->hasMany(TransaksiDetail::class, 'transaksi_id', 'id');
    }
}
