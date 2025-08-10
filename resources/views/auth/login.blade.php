@extends('layouts.app')

@section('title', 'Login - Kantin Fintech')

@section('content')
<div class="min-h-screen flex">

    <!-- Kolom Kiri: Branding & Informasi (Hanya tampil di layar besar) -->
    <div class="hidden lg:flex w-full lg:w-1/2 bg-sky-600 justify-around items-center p-12">
        <div class="text-white max-w-md">
            <a href="/" class="flex items-center space-x-3 mb-8">
                <div class="w-12 h-12 bg-sky-500 rounded-lg flex items-center justify-center shadow">
                     <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">Kantin Fintech</h1>
                    <p class="text-sm text-sky-100">SMKN 64 Jakarta</p>
                </div>
            </a>
            <h2 class="text-4xl font-bold mb-4 leading-tight">Selamat Datang Kembali!</h2>
            <p class="text-sky-100 mb-8">
                Masuk untuk melanjutkan transaksi, melihat riwayat jajan, atau mengelola produk di kantin Anda.
            </p>
            <div class="mt-10 p-6 bg-sky-600/50 rounded-lg border border-sky-400">
                 <p class="flex items-center">
                    <i class="fa-solid fa-lightbulb text-yellow-300 mr-3"></i>
                    <span>Lupa password Anda? Hubungi admin sekolah untuk bantuan reset.</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Formulir Login -->
    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-6 sm:p-12">
        <div class="max-w-md w-full">
            <!-- Header Formulir -->
            <div class="text-left mb-10">
                <h2 class="text-3xl font-bold text-slate-800">Masuk ke Akun Anda</h2>
                <p class="text-gray-500 mt-2">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:text-sky-500 transition-colors">Daftar di sini</a></p>
            </div>

            <!-- Formulir -->
            <form id="loginForm" class="space-y-6">
                @csrf

                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input id="username" name="username" type="text" required
                           class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500"
                           placeholder="Masukkan username Anda" value="{{ old('username') }}">
                    <div id="username-error" class="hidden text-red-600 text-sm mt-1"></div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required
                               class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 pr-10"
                               placeholder="Masukkan password Anda">
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            {{-- Ikon akan diubah oleh JS --}}
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <div id="password-error" class="hidden text-red-600 text-sm mt-1"></div>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-4">
                    <button type="submit" id="loginButton" data-original-text="Masuk"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-sky-600 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 transition-colors duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                        Masuk
                    </button>
                </div>
            </form>

            
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });
    }

    if (loginForm && loginButton) {
        loginForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            clearErrors();
            loginButton.disabled = true;
            const formData = new FormData(loginForm);

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        username: formData.get('username'),
                        password: formData.get('password')
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    localStorage.setItem('auth_token', data.token);
                    localStorage.setItem('user', JSON.stringify(data.user));
                    showAlert('Login berhasil! Mengalihkan...', 'success');

                    setTimeout(() => {
                        const role = data.user.role.name;
                        switch (role) {
                            case 'admin':
                                window.location.href = '/admin/dashboard';
                                break;
                            case 'bank':
                                window.location.href = '/bank/dashboard';
                                break;
                            case 'kantin':
                                window.location.href = '/kantin/dashboard';
                                break;
                            case 'siswa':
                                window.location.href = '/siswa/dashboard';
                                break;
                            default:
                                window.location.href = '/dashboard';
                        }
                    }, 1000);
                } else {
                    if (data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            const errorElement = document.getElementById(`${field}-error`);
                            if (errorElement) {
                                errorElement.textContent = data.errors[field][0];
                                errorElement.classList.remove('hidden');
                            }
                        });
                    } else {
                        showAlert(data.error || 'Terjadi kesalahan saat login', 'error');
                    }
                }
            } catch (err) {
                showAlert('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
            } finally {
                loginButton.disabled = false;
            }
        });
    }

    function clearErrors() {
        document.querySelectorAll('[id$="-error"]').forEach(el => {
            el.classList.add('hidden');
            el.textContent = '';
        });
    }

});
</script>
@endpush
@endsection
