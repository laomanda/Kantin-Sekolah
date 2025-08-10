<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;
class TransaksiDetailController extends Controller
{
    public function index() {
        $details = TransaksiDetail::with(['transaksi', 'barang'])->get();
        return response()->json($details);
    }

    public function show($id) {
        $detail = TransaksiDetail::with(['transaksi', 'barang'])->findOrFail($id);
        return response()->json($detail);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'transaksi_id' => 'required|exists:transaksi,id',
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer',
            'subtotal' => 'required|numeric',
        ]);

        $detail = TransaksiDetail::create($validated);
        return response()->json($detail, 201);
    }

    public function update(Request $request, $id) {
        $detail = TransaksiDetail::findOrFail($id);

        $validated = $request->validate([
            'transaksi_id' => 'required|exists:transaksi,id',
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer',
            'subtotal' => 'required|numeric',
        ]);

        $detail->update($validated);
        return response()->json($detail);
    }

    // public function destroy($id) {
    //     $detail = TransaksiDetail::findOrFail($id);
    //     $detail->delete();
    //     return response()->json(null, 204);
    // }
} 
