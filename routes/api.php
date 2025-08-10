<?php

use App\Http\Controllers\Api\KantinBarangController;
use App\Http\Controllers\Api\KantinTransaksiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\LogTransaksiController;
use App\Http\Controllers\Api\PembelianController;
use App\Http\Controllers\TransaksiDetailController;

/*
|--------------------------------------------------------------------------
| Rute Publik (Tidak Perlu Login)
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Rute yang Dilindungi (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Rute Umum untuk semua peran yang sudah login
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/whoami', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'role' => $request->user()->role->name ?? null,
        ]);
    });

    /*
    |--------------------------------------------------------------------------
    | Rute untuk Peran: SISWA
    | Prefix: /api/siswa/...
    |--------------------------------------------------------------------------
    */
    Route::prefix('siswa')->middleware('checkrole:siswa')->group(function () {

        Route::get('/profil', function () {
            $user = request()->user();
            $siswa = $user->siswa()->with('wallet')->first();
            return response()->json([
                'user' => $user->load('role'),
                'siswa' => $siswa,
            ]);
        });

        Route::get('/barang', [BarangController::class, 'index']);

        // Rute untuk transaksi PEMBELIAN
        Route::get('/transaksi', [TransaksiController::class, 'index']);
        Route::post('/pembelian', [PembelianController::class, 'store']);

        // PERBAIKAN: Menambahkan rute GET untuk TOP UP
        Route::get('/topups', [TopupController::class, 'index']);
        Route::post('/topups', [TopupController::class, 'store']);

        // PERBAIKAN: Menambahkan rute GET dan POST untuk WITHDRAWAL
        Route::get('/withdrawals', [WithdrawalController::class, 'index']);
        Route::post('/withdrawals', [WithdrawalController::class, 'store']);
    });


    /*
    |--------------------------------------------------------------------------
    | Rute untuk Peran: KANTIN
    | Prefix: /api/kantin/...
    |--------------------------------------------------------------------------
    */
    Route::prefix('kantin')->middleware('checkrole:kantin')->group(function () {
        // URL: GET, POST, PUT, DELETE /api/kantin/barang
        Route::get('/transaksi', [KantinTransaksiController::class, 'index']);

        // URL: GET, POST, PUT, DELETE /api/kantin/barang
        Route::apiResource('/barang', KantinBarangController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | Rute untuk Peran: BANK
    | Prefix: /api/bank/...
    |--------------------------------------------------------------------------
    */
    Route::prefix('bank')->middleware('checkrole:bank')->group(function () {
        // Laporan
        Route::get('/laporan', [LaporanController::class, 'laporanBank']);

        // Topups
        Route::get('/topups', [TopupController::class, 'index']);
        Route::put('/topups/{topup}', [TopupController::class, 'update']); // Eksplisit menggunakan PUT

        // Withdrawals
        Route::get('/withdrawals', [WithdrawalController::class, 'index']);
        Route::put('/withdrawals/{withdrawal}', [WithdrawalController::class, 'update']); // Eksplisit menggunakan PUT
    });


    /*
    |--------------------------------------------------------------------------
    | Rute untuk Peran: ADMIN
    | Prefix: /api/admin/...
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->middleware('checkrole:admin')->group(function () {
        // Manajemen User & Role
        Route::apiResource('/users', UserController::class);
        Route::apiResource('/roles', RoleController::class);
        Route::apiResource('/siswa', SiswaController::class);

        // Manajemen Finansial Penuh
        Route::apiResource('/wallets', WalletController::class);
        Route::get('/transaksi', [TransaksiController::class, 'indexForAdmin']);
        Route::get('/topups', [TopupController::class, 'indexForAdmin']);
        Route::get('/withdrawals', [WithdrawalController::class, 'indexForAdmin']);
        Route::apiResource('/barang', BarangController::class);
        Route::apiResource('/log-transaksi', LogTransaksiController::class);

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'laporanAdmin']);
        Route::get('/dashboard-stats', [LaporanController::class, 'dashboardStats']);

        // Data Tambahan
        Route::get('/roles-list', fn() => \App\Models\Role::all());
        Route::get('/siswa-list', fn() => \App\Models\Siswa::select('id', 'nis', 'nama')->get());
    });
});
