<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'siswa';

    protected $guarded = [];

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function topups()
    {
        return $this->hasMany(Topup::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function logTransaksis()
    {
        return $this->hasMany(LogTransaksi::class);
    }
}
