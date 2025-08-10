<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'username',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
            'password' => 'hashed',
        ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    /**
     * ===================================================================
     * KUNCI PERBAIKAN FINAL: Tambahkan fungsi relasi ini.
     * Ini memberitahu Laravel bahwa seorang User (Kantin) dapat memiliki banyak Barang.
     * ===================================================================
     */
    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
