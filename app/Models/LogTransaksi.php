<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogTransaksi extends Model
{
    use HasFactory;

    /**
     * PERBAIKAN: Secara eksplisit memberitahu Laravel nama tabel yang benar.
     * Laravel tidak akan lagi menebak nama tabel menjadi 'log_transaksis'.
     */
    protected $table = 'log_transaksi';

    protected $fillable = [
        'siswa_id',
        'jenis',
        'nominal',
        'tanggal',
        'keterangan',
    ];

    public function siswa() {
        return $this->belongsTo(Siswa::class);
    }
}
