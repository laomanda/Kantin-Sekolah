<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    use HasFactory;

    protected $table = 'transaksi_detail';

    /**
     * KUNCI PERBAIKAN:
     * Menambahkan 'quantity' dan 'harga' ke dalam daftar kolom yang bisa diisi.
     * Ini akan memastikan data jumlah pembelian tersimpan di database.
     */
    protected $fillable = [
        'transaksi_id',
        'barang_id',
        'jumlah',
        'subtotal',
    ];

    /**
     * Relasi kembali ke Transaksi (Best practice).
     */
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id', 'id');
    }

    /**
     * Relasi ke Barang.
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'id');
    }
}
