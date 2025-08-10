<?php

namespace App\Http\Controllers;

use App\Models\Topup;
use App\Models\Wallet;
use App\Models\LogTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TopupController extends Controller
{
    /**
     * @var Topup
     */
    protected $model; // <-- 1. TAMBAHKAN PROPERTI INI

    /**
     * 2. TAMBAHKAN CONSTRUCTOR INI
     */
    public function __construct(Topup $model)
    {
        $this->model = $model;
    }

    /**
     * Menampilkan daftar permintaan topup.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user && $user->role->name === 'siswa' && $user->siswa) {
            // Jika yang meminta adalah siswa, kembalikan hanya datanya
            $topups = Topup::where('siswa_id', $user->siswa->id)->latest()->get();
            return response()->json($topups);
        }

        // Jika bukan siswa (misal Admin), kembalikan semua
        $allTopups = Topup::with(['siswa.user', 'user'])->latest()->get();
        return response()->json($allTopups);
    }

    public function indexForAdmin()
    {
        $allTopups = Topup::with(['siswa:id,nama', 'user:id,username'])->latest()->get();
        return response()->json($allTopups);
    }

/**
     * Menampilkan detail satu topup.
     */
    public function show($id)
    {
        $topup = $this->model->with(['siswa.user', 'user'])->findOrFail($id);
        return response()->json($topup);
    }

    /**
     * Menyimpan permintaan topup baru dari siswa.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->siswa) {
            return response()->json(['error' => 'Data siswa tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'jumlah' => 'required|numeric|min:10000',
        ]);

        $topup = $this->model->create([
            'siswa_id' => $user->siswa->id,
            'jumlah' => $validated['jumlah'],
            'status' => 'pending',
            'user_id' => null,
        ]);

        return response()->json(['message' => 'Permintaan top up berhasil diajukan.', 'data' => $topup], 201);
    }

    /**
     * Memperbarui status topup (dipanggil oleh Bank).
     */
    public function update(Request $request, $id)
    {
        $userBank = Auth::user();

        $validated = $request->validate([
            'status' => 'required|in:completed,rejected',
        ]);

        $topup = $this->model->with('siswa.wallet')->findOrFail($id);

        if ($topup->status !== 'pending') {
            return response()->json(['error' => 'Permintaan ini sudah diproses.'], 422);
        }

        try {
            DB::beginTransaction();

            $topup->status = $validated['status'];
            $topup->user_id = $userBank->id;
            $topup->save();

            if ($validated['status'] === 'completed') {
                $wallet = $topup->siswa->wallet;
                if (!$wallet) {
                    throw new \Exception('Siswa tidak memiliki wallet.');
                }
                $wallet->increment('saldo', $topup->jumlah);

                LogTransaksi::create([
                    'siswa_id' => $topup->siswa_id,
                    'jenis' => 'topup',
                    'nominal' => $topup->jumlah,
                    'keterangan' => 'Top up disetujui oleh Bank. ID Topup: ' . $topup->id,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Status top up berhasil diperbarui.',
                'data' => $topup->load(['siswa.user', 'user'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
}
