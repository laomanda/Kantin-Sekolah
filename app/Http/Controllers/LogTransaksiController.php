<?php

namespace App\Http\Controllers;

use App\Models\LogTransaksi;
use Illuminate\Http\Request;

class LogTransaksiController extends Controller
{
    public function index() {
        $logTransaksi = LogTransaksi::with('siswa')->get();
        return response()->json($logTransaksi);
    }

    public function show($id) {
        $log = LogTransaksi::with('siswa')->findOrFail($id);
        return response()->json($log);
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis' => 'required|in:topup,withdrawal,pembelian',
            'nominal' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        $log =LogTransaksi::create($validated);
        return response()->json($log, 201);
    }

    public function update(Request $request, $id) {
        $log = LogTransaksi::findOrFail($id);

        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis' => 'required|in:topup,withdrawal,pembelian',
            'nominal' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        $log->update($validated);
        return response()->json($log);
    }

    public function destroy($id) {
        $log = LogTransaksi::findOrFail($id);
        $log->delete();
        return response()->json(null, 204);
    }
} 