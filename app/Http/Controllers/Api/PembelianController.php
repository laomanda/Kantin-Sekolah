<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\LogTransaksi;
use Throwable;

class PembelianController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|integer|exists:barang,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $siswa = $user->siswa;
        if (!$siswa) {
            return response()->json(['message' => 'Data profil siswa tidak ditemukan.'], 404);
        }
        $wallet = $siswa->wallet;
        if (!$wallet) {
            return response()->json(['message' => 'Wallet siswa tidak ditemukan.'], 404);
        }

        $totalHarga = 0;
        foreach ($validated['items'] as $item) {
            $barang = Barang::find($item['barang_id']);
            if ($barang->stok < $item['quantity']) {
                return response()->json([
                    'message' => 'Stok untuk "' . $barang->nama_barang . '" tidak mencukupi. Sisa stok: ' . $barang->stok,
                ], 422);
            }
            $totalHarga += $barang->harga * $item['quantity'];
        }

        if ($wallet->saldo < $totalHarga) {
            return response()->json([
                'message' => 'Saldo Anda tidak mencukupi untuk transaksi ini.',
            ], 422);
        }

        try {
            DB::transaction(function () use ($validated, $siswa, $wallet, $totalHarga) {
                $transaksi = Transaksi::create(['siswa_id' => $siswa->id, 'total' => $totalHarga]);

                foreach ($validated['items'] as $item) {
                    $barang = Barang::lockForUpdate()->find($item['barang_id']);
                    $itemTotal = $barang->harga * $item['quantity'];

                    // ==========================================================
                    // PERBAIKAN UTAMA ADA DI SINI
                    // ==========================================================
                    TransaksiDetail::create([
                        'transaksi_id' => $transaksi->id,
                        'barang_id' => $barang->id,
                        'jumlah' => $item['quantity'], // <-- Ganti 'quantity' menjadi 'jumlah'
                        'subtotal' => $itemTotal,     // <-- Ganti 'jumlah' menjadi 'subtotal'
                    ]);
                    // ==========================================================

                    $barang->decrement('stok', $item['quantity']);
                }

                $wallet->decrement('saldo', $totalHarga);

                LogTransaksi::create([
                   'siswa_id' => $siswa->id,
                   'jenis' => 'purchase',
                   'nominal' => $totalHarga,
                   'keterangan' => 'Pembelian. ID Transaksi: ' . $transaksi->id,
                ]);
            });

            return response()->json(['message' => 'Pembelian berhasil!'], 201);
        } catch (Throwable $e) {
            Log::error('Kesalahan Transaksi Pembelian: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
            return response()->json(['message' => 'Terjadi kesalahan internal pada server. Silakan hubungi admin.'], 500);
        }
    }
}
