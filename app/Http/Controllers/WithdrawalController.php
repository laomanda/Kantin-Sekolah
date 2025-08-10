<?php

namespace App\Http\Controllers;

use App\Models\Withdrawal;
use App\Models\LogTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Throwable;

class WithdrawalController extends Controller
{
    /**
     * Menampilkan daftar permintaan withdrawal.
     * Logika ini sekarang bisa menangani Siswa dan Bank/Admin.
     */
    public function index()
    {
        $user = Auth::user();
        $role = $user->role->name;

        // JIKA YANG LOGIN ADALAH SISWA
        if ($role === 'siswa' && $user->siswa) {
            $withdrawals = Withdrawal::where('siswa_id', $user->siswa->id)->latest()->get();
            return response()->json($withdrawals);
        }

        // JIKA YANG LOGIN ADALAH BANK atau ADMIN
        if ($role === 'bank' || $role === 'admin') {
            // whereHas memastikan hanya mengambil data withdrawal yang siswanya masih ada
            $withdrawals = Withdrawal::whereHas('siswa.user')
                ->with(['siswa:id,nama', 'user:id,username']) // Ambil data siswa dan user bank/admin yg memproses
                ->latest()
                ->get();
            return response()->json($withdrawals);
        }

        // Default jika role tidak dikenali
        return response()->json([]);
    }

    public function indexForAdmin()
    {
        $withdrawals = Withdrawal::with(['siswa:id,nama', 'user:id,username as user'])->latest()->get();
        return response()->json($withdrawals);
    }

    /**
     * Menyimpan permintaan withdrawal baru (hanya untuk SISWA).
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        // Pastikan hanya siswa yang bisa mengajukan
        if ($user->role->name !== 'siswa' || !$user->siswa) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $siswa = $user->siswa;
        if (!$siswa->wallet) {
            return response()->json(['message' => 'Wallet tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'jumlah' => 'required|numeric|min:10000',
        ]);

        $jumlahPenarikan = $validated['jumlah'];

        if ($siswa->wallet->saldo < $jumlahPenarikan) {
            return response()->json(['message' => 'Saldo Anda tidak cukup untuk melakukan penarikan.'], 422);
        }

        Withdrawal::create([
            'siswa_id' => $siswa->id,
            'jumlah' => $jumlahPenarikan,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Permintaan penarikan berhasil diajukan.'], 201);
    }

    /**
     * Memperbarui status withdrawal (hanya untuk BANK atau ADMIN).
     */
    public function update(Request $request, Withdrawal $withdrawal)
    {
        $user = Auth::user();
        // Pastikan hanya bank atau admin yang bisa update
        if (!in_array($user->role->name, ['bank', 'admin'])) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:completed,rejected',
            'keterangan_admin' => 'nullable|string|max:255' // Opsional untuk alasan penolakan
        ]);

        // Periksa status sebelum diproses
        if ($withdrawal->status !== 'pending') {
            return response()->json(['message' => 'Permintaan ini sudah diproses.'], 422);
        }

        // Periksa saldo siswa jika statusnya 'completed'
        if ($validated['status'] === 'completed' && $withdrawal->siswa->wallet->saldo < $withdrawal->jumlah) {
            // Otomatis tolak jika saldo tidak cukup
            $withdrawal->status = 'rejected';
            $withdrawal->keterangan_admin = 'Ditolak otomatis karena saldo siswa tidak mencukupi.';
            $withdrawal->user_id = $user->id; // Catat siapa yang mencoba memproses
            $withdrawal->save();

            return response()->json(['message' => 'Permintaan ditolak karena saldo siswa tidak cukup.'], 422);
        }

        DB::beginTransaction();
        try {
            $withdrawal->status = $validated['status'];
            $withdrawal->user_id = $user->id; // Catat ID bank/admin yang memproses
            if ($request->filled('keterangan_admin')) {
                $withdrawal->keterangan_admin = $validated['keterangan_admin'];
            }
            $withdrawal->save();

            // Jika disetujui, kurangi saldo siswa dan catat di log
            if ($validated['status'] === 'completed') {
                $wallet = $withdrawal->siswa->wallet;
                $wallet->decrement('saldo', $withdrawal->jumlah);

                LogTransaksi::create([
                    'siswa_id' => $withdrawal->siswa_id,
                    'jenis' => 'withdrawal',
                    'nominal' => $withdrawal->jumlah,
                    'keterangan' => 'Penarikan disetujui oleh Bank/Admin. ID Withdrawal: ' . $withdrawal->id,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Status penarikan berhasil diperbarui.',
                'data' => $withdrawal->load(['siswa:id,nama', 'user:id,username'])
            ]);

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Gagal update withdrawal: ' . $e->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan saat memproses permintaan.'], 500);
        }
    }
}
