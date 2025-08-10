<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index() {
        $barangs = Barang::with(['user', 'transaksiDetails'])->get();
        return response()->json($barangs);
    }

    public function indexForSiswa()
    {
        return Barang::with('user:id,name')
            ->where('stok', '>', 0)
            ->latest()
            ->get();
    }

    public function show($id) {
        $barang = Barang::with(['user', 'transaksiDetails'])->findOrFail($id);
        return response()->json($barang);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'user_id' => 'required|exists:users,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('barang', 'public');
            $validated['image'] = $imagePath;
        }

        $barang = Barang::create($validated);
        return response()->json($barang, 201);
    }

    public function update(Request $request, $id) {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'user_id' => 'required|exists:users,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('barang', 'public');
            $validated['image'] = $imagePath;
        }

        $barang->update($validated);
        return response()->json($barang);
    }

    public function destroy($id) {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return response()->json(null, 204);
    }
}
