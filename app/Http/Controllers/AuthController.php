<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Wallet;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)
            ->with('role') // Eager loading ini sudah sangat bagus!
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Username atau password salah.'], 401);
        }

        // Generate Sanctum token
        $token = $user->createToken('api-token')->plainTextToken;

        // GANTI BARIS `redirect` DENGAN BARIS INI:
        return response()->json([
            'message' => 'Login berhasil!',
            'user' => $user,
            'token' => $token
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|confirmed',
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
        ]);

        try {
            DB::beginTransaction();

            $siswaRole = Role::where('name', 'siswa')->first();

            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role_id' => $siswaRole->id,
            ]);

            $siswa = Siswa::create([
                'user_id' => $user->id,
                'nama' => $request->nama,
                'nis' => $request->nis,
                'kelas' => $request->kelas,
            ]);

            Wallet::create([
                'siswa_id' => $siswa->id,
                'saldo' => 0,
            ]);

            DB::commit();
            // Generate Sanctum token setelah register
            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'message' => 'Registrasi berhasil',
                'token' => $token,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.'], 500);
        }
    }

    public function logout(Request $request)
    {
        if (!$request->user() || !$request->user()->currentAccessToken()) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout berhasil']);
    }
}
