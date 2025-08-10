<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Topup;
use App\Models\Transaksi;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use App\Models\TransaksiDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;

class LaporanController extends Controller
{
    // Laporan untuk admin: rekap semua transaksi, topup, withdrawal
    public function laporanAdmin(Request $request)
    {
        $start = $request->query('start_date');
        $end = $request->query('end_date');

        $topups = Topup::with(['siswa.user'])
            ->when($start, fn($q) => $q->whereDate('tanggal', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('tanggal', '<=', $end))
            ->orderBy('tanggal', 'desc')->get();
        $withdrawals = Withdrawal::with(['siswa.user'])
            ->when($start, fn($q) => $q->whereDate('tanggal', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('tanggal', '<=', $end))
            ->orderBy('tanggal', 'desc')->get();
        $transaksi = Transaksi::with(['siswa.user'])
            ->when($start, fn($q) => $q->whereDate('tanggal', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('tanggal', '<=', $end))
            ->orderBy('tanggal', 'desc')->get();

        return response()->json([
            'topups' => $topups,
            'withdrawals' => $withdrawals,
            'transaksi' => $transaksi,
            'total_topup' => $topups->sum('jumlah'),
            'total_withdrawal' => $withdrawals->sum('jumlah'),
            'total_transaksi' => $transaksi->sum('total'),
            'filter' => [
                'start_date' => $start,
                'end_date' => $end,
            ],
        ]);
    }

    // app/Http/Controllers/LaporanController.php

    public function dashboardStats()
    {
        // --- METRIK KEUANGAN ---
        $totalTopup = Topup::where('status', 'completed')->sum('jumlah');
        $totalWithdrawal = Withdrawal::where('status', 'completed')->sum('jumlah');

        // --- METRIK TRANSAKSI HARI INI ---
        $transaksiHariIni = Transaksi::whereDate('created_at', Carbon::today());
        $totalTransaksiHariIni = (clone $transaksiHariIni)->sum('total');
        $transaksiIdsHariIni = (clone $transaksiHariIni)->pluck('id');
        $itemTerjualHariIni = TransaksiDetail::whereIn('transaksi_id', $transaksiIdsHariIni)->sum('jumlah');

        // --- METRIK INVENTARIS ---
        $barangTersedia = Barang::where('stok', '>', 0)->count();
        $barangHabis = Barang::where('stok', '=', 0)->count();

        // --- METRIK PENGGUNA ---
        $totalUsers = User::count(); // Tambahkan ini kembali

        // Kembalikan semua data yang dibutuhkan oleh frontend
        return response()->json([
            'total_topup' => (float) $totalTopup,
            'total_withdrawal' => (float) $totalWithdrawal,
            'total_transaksi_hari_ini' => (float) $totalTransaksiHariIni,
            'item_terjual_hari_ini' => (int) $itemTerjualHariIni,
            'barang_tersedia' => (int) $barangTersedia,
            'barang_habis' => (int) $barangHabis,
            'total_users' => (int) $totalUsers, // Pastikan ini ada di respons
        ]);
    }

    // Laporan untuk bank mini: hanya topup dan withdrawal yang diproses oleh user bank yang login
    public function laporanBank(Request $request)
    {
        // 1. Menghitung total dana yang disetujui (completed)
        $totalTopup = Topup::where('status', 'completed')->sum('jumlah');
        $totalWithdrawal = Withdrawal::where('status', 'completed')->sum('jumlah');

        // 2. Menghitung jumlah permintaan yang masih menunggu (pending)
        $pendingTopups = Topup::where('status', 'pending')->count();
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();
        $totalPending = $pendingTopups + $pendingWithdrawals;

        // 3. Mengambil 5 aktivitas terbaru yang TELAH DIPROSES (completed atau rejected)
        $recentTopups = Topup::with('siswa:id,nama') // Eager load relasi siswa, hanya kolom id dan nama
            ->whereIn('status', ['completed', 'rejected'])
            ->latest('updated_at') // Urutkan berdasarkan kapan terakhir diubah
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $item->type = 'topup'; // Tambahkan properti 'type' untuk frontend
                return $item;
            });

        $recentWithdrawals = Withdrawal::with('siswa:id,nama')
            ->whereIn('status', ['completed', 'rejected'])
            ->latest('updated_at')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $item->type = 'withdrawal'; // Tambahkan properti 'type'
                return $item;
            });

        // 4. Gabungkan, urutkan lagi, dan ambil 5 teratas dari gabungan keduanya
        $recentProcessed = $recentTopups
            ->concat($recentWithdrawals)
            ->sortByDesc('updated_at')
            ->take(5)
            ->values(); // Reset keys agar menjadi array standar [0, 1, 2, ...]

        // 5. Kembalikan data dalam format JSON yang dibutuhkan oleh frontend
        return response()->json([
            'total_topup' => (float) $totalTopup,
            'total_withdrawal' => (float) $totalWithdrawal,
            'total_pending' => $totalPending,
            'recent_processed' => $recentProcessed,
        ]);
    }

    public function getAdminChartData()
    {
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays(6);

        // Mengambil data Pemasukan (Top Up 'completed') per hari
        $pemasukan = Topup::where('status', 'completed')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get([
                DB::raw('DATE(updated_at) as date'),
                DB::raw('SUM(jumlah) as total')
            ])
            ->pluck('total', 'date');

        // Mengambil data Pengeluaran (Transaksi Penjualan) per hari
        $pengeluaran = Transaksi::whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get([
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total')
            ])
            ->pluck('total', 'date');

        // Menyiapkan data untuk 7 hari terakhir, mengisi 0 jika tidak ada transaksi
        $labels = [];
        $dataPemasukan = [];
        $dataPengeluaran = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateString = $date->format('Y-m-d');

            // Format label menjadi "Sen, 23 Jul"
            $labels[] = $date->translatedFormat('D, j M');

            $dataPemasukan[] = $pemasukan->get($dateString, 0);
            $dataPengeluaran[] = $pengeluaran->get($dateString, 0);
        }

        return response()->json([
            'labels' => $labels,
            'pemasukan' => $dataPemasukan,
            'pengeluaran' => $dataPengeluaran,
        ]);
    }
}
