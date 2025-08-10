<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index() {
        $wallets = Wallet::with('siswa')->get();
        return response()->json($wallets);
    }

    public function show($id) {
        $wallet = Wallet::with('siswa')->findOrFail($id);
        return response()->json($wallet);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'saldo' => 'required|numeric',
            'siswa_id' => 'required|exists:siswa,id',
        ]);
        $wallet = Wallet::create($validated);
        return response()->json($wallet, 201);
    }

    public function update(Request $request, $id) {
        $wallet = Wallet::findOrFail($id);
        $validated = $request->validate([
            'saldo' => 'required|numeric',
            'siswa_id' => 'required|exists:siswa,id',
        ]);
        $wallet->update($validated);
        return response()->json($wallet);
    }

    // public function destroy($id)  {
    //     $wallet = Wallet::findOrFail($id);
    //     $wallet->delete();
    //     return response()->json(null, 204);
    // }
} 
