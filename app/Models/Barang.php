<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'barang';

    protected $fillable = [
        'nama_barang',
        'harga',
        'stok',
        'image',
        'user_id', // Pastikan user_id bisa diisi
    ];

    /**
     * Relasi ke User (Kantin yang memiliki barang).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke TransaksiDetail.
     * Satu barang bisa ada di banyak detail transaksi.
     */
    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}
