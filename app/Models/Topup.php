<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'user_id',
        'jumlah',
        'tanggal',
    ];

    public function siswa() {
        return $this->belongsTo(Siswa::class);
    }

    public function user()
    {
        // Parameter kedua ('user_id') adalah foreign key di tabel 'topups'.
        return $this->belongsTo(User::class, 'user_id');
    }
}
