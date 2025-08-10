<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index() {
        $data = Siswa::with([
            'user',
            'wallet',
            'topups',
            'withdrawals',
            'transaksis',
            'logTransaksis',
        ])->get();
        return response()->json($data);
    }

    public function show($id) {
        $siswa = Siswa::with([
            'user',
            'wallet',
            'topups',
            'withdrawals',
            'transaksis',
            'logTransaksis',
        ])->findOrFail($id);
        return response()->json($siswa);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'user_id' => 'required|exists:users,id',
        ]);
        \Log::info('STORE SISWA DIPANGGIL', $validated);
        $siswa = Siswa::create($validated);
        if (!$siswa) {
            return response()->json(['error' => 'Failed to create siswa', 'validated' => $validated], 500);
        }
        return response()->json($siswa, 201);
    }

    public function update(Request $request, $id) {
        $siswa = Siswa::findOrFail($id);
        $validated = $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis,' . $id,
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'user_id' => 'required|exists:users,id',
        ]);
        $siswa->update($validated);
        return response()->json($siswa);
    }

    public function destroy($id) {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return response()->json(null, 204);
    }
}
