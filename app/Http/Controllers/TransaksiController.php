<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;

        if (!$siswa) {
            return response()->json(['message' => 'Profil siswa tidak ditemukan.'], 404);
        }

        $transaksis = Transaksi::where('siswa_id', $siswa->id)
            ->with('details.barang') // Ini memuat relasi yang baru kita buat
            ->latest()
            ->paginate(10); // Menggunakan paginasi untuk "Lihat Lebih Banyak"

        return response()->json($transaksis);
    }

    public function indexForAdmin()
    {
        // Admin melihat semua transaksi
        $transaksis = Transaksi::with(['siswa:id,nama'])->latest()->paginate(10);
        return response()->json($transaksis);
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['siswa', 'transaksiDetails'])->findOrFail($id);
        return response()->json($transaksi);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'total' => 'required|numeric',
        ]);

        $transaksi = Transaksi::create($validated);
        return response()->json($transaksi, 201);
    }

    // Update transaksi: siswa tidak boleh, kantin/bank hanya bisa ajukan permintaan edit, admin bisa update
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $transaksi = Transaksi::findOrFail($id);
        $role = $user->role->name;

        if ($role === 'siswa') {
            return response()->json(['error' => 'Siswa tidak diizinkan mengedit transaksi'], 403);
        }

        if (in_array($role, ['kantin', 'bank'])) {
            // Simpan permintaan edit ke log/permintaan (implementasi detail bisa dikembangkan)
            // Contoh: simpan ke tabel edit_requests (belum diimplementasi penuh)
            // Edit request bisa berisi: user_id, transaksi_id, data_baru, status (menunggu, disetujui, ditolak)
            return response()->json(['message' => 'Permintaan edit transaksi telah diajukan, menunggu persetujuan admin.'], 202);
        }

        // Hanya admin yang bisa update transaksi langsung
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'total' => 'required|numeric',
        ]);
        $transaksi->update($validated);
        return response()->json($transaksi);
    }

    // public function destroy($id) {
    //     $transaksi = Transaksi::findOrFail($id);
    //     $transaksi->delete();
    //     return response()->json(null, 204);
    // }
}
