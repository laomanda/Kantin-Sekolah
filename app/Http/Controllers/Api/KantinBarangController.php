<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KantinBarangController extends Controller
{
    public function index()
    {
        return Auth::user()->barangs()->latest()->get();
    }

    public function show(Barang $barang)
    {
        if ($barang->user_id !== Auth::id()) {
            return response()->json(['message' => 'Akses ditolak'], 403);
        }
        return response()->json($barang);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('barang', 'public');
        }

        $barang = Auth::user()->barangs()->create($validated);
        return response()->json($barang, 201);
    }

    public function update(Request $request, Barang $barang)
    {
        if ($barang->user_id !== Auth::id()) {
            return response()->json(['message' => 'Akses ditolak'], 403);
        }

        $validated = $request->validate([
            'nama_barang' => 'sometimes|required|string|max:100',
            'harga' => 'sometimes|required|numeric|min:0',
            'stok' => 'sometimes|required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $request->validate(['image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048']);
            if ($barang->image) {
                Storage::disk('public')->delete($barang->image);
            }
            $validated['image'] = $request->file('image')->store('barang', 'public');
        }

        $barang->update($validated);
        return response()->json($barang);
    }

    public function destroy(Barang $barang)
    {
        if ($barang->user_id !== Auth::id()) {
            return response()->json(['message' => 'Akses ditolak'], 403);
        }
        if ($barang->image) {
            Storage::disk('public')->delete($barang->image);
        }
        $barang->delete();
        return response()->json(null, 204);
    }
}
