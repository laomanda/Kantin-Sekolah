<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KantinTransaksiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'User tidak terotentikasi.'], 401);
        }

        $barangIds = $user->barangs()->pluck('id');

        $transaksis = Transaksi::whereHas('details', function ($query) use ($barangIds) {
            $query->whereIn('barang_id', $barangIds);
        })
        // PERBAIKAN: Menggunakan `whereHas` untuk memastikan siswa masih ada
        ->whereHas('siswa')
        ->with([
            'siswa' => function ($query) {
                // Hanya ambil kolom yang diperlukan dari siswa
                $query->select('id', 'nama');
            },
            'details' => function ($query) use ($barangIds) {
                // Hanya muat detail yang relevan dengan barang milik kantin
                $query->whereIn('barang_id', $barangIds)->with('barang:id,nama_barang');
            }
        ])
        ->latest()
        ->get();

        return response()->json($transaksis);
    }
}
