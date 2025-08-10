@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Kantin Fintech')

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
            <h2 class="text-4xl font-bold mb-4 leading-tight">Satu Akun untuk Semua Kemudahan.</h2>
            <p class="text-sky-100 mb-8">Bergabunglah dengan ekosistem digital kami dan nikmati berbagai keuntungan:</p>
            <ul class="space-y-4">
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-white mt-1 mr-3"></i>
                    <span>Transaksi non-tunai yang cepat dan aman.</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-white mt-1 mr-3"></i>
                    <span>Top up saldo dengan mudah kapan saja.</span>
                </li>
                <li class="flex items-start">
                    <i class="fa-solid fa-check-circle text-white mt-1 mr-3"></i>
                    <span>Akses laporan dan riwayat jajan secara transparan.</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Kolom Kanan: Formulir Registrasi -->
    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-6 sm:p-12">
        <div class="max-w-md w-full">
            <!-- Header Formulir -->
            <div class="text-left mb-10">
                <h2 class="text-3xl font-bold text-slate-800">Buat Akun Anda</h2>
                <p class="text-gray-500 mt-2">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-sky-600 hover:text-sky-500 transition-colors">Masuk di sini</a></p>
            </div>

            <!-- Formulir -->
            <form id="registerForm" class="space-y-5">
                @csrf

                <!-- Username & NIS (Dalam satu baris) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Username <span class="text-red-500">*</span></label>
                        <input id="username" name="username" type="text" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" placeholder="cth: john.doe">
                        <div id="username-error" class="hidden text-red-600 text-sm mt-1"></div>
                    </div>
                    <div>
                        <label for="nis" class="block text-sm font-medium text-gray-700">NIS <span class="text-red-500">*</span></label>
                        <input id="nis" name="nis" type="text" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" placeholder="Nomor Induk Siswa">
                        <div id="nis-error" class="hidden text-red-600 text-sm mt-1"></div>
                    </div>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="nama" name="nama" type="text" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" placeholder="Sesuai nama di absensi">
                    <div id="nama-error" class="hidden text-red-600 text-sm mt-1"></div>
                </div>

                <!-- Kelas -->
                <div>
                    <label for="kelas" class="block text-sm font-medium text-gray-700">Kelas <span class="text-red-500">*</span></label>
                    <select id="kelas" name="kelas" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500">
                        <option value="" disabled selected>Pilih kelas Anda</option>
                        <optgroup label="Kelas X">
                            <option value="X-1">X RPL 1</option>
                            <option value="X-2">X RPL 2</option>
                            <option value="X-3">X DKV 1</option>
                            <option value="X-4">X DKV 2</option>
                        </optgroup>
                        <optgroup label="Kelas XI">
                            <option value="XI-1">XI RPL 1</option>
                            <option value="XI-2">XI RPL 2</option>
                            <option value="XI-4">XI DKV</option>
                        </optgroup>
                         <optgroup label="Kelas XII">
                            <option value="XII-1">XII DKV 1</option>
                            <option value="XII-2">XII DKV 2</option>
                            <option value="XII-3">XII RPL</option>
                        </optgroup>
                    </select>
                    <div id="kelas-error" class="hidden text-red-600 text-sm mt-1"></div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                    <input id="password" name="password" type="password" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" placeholder="Minimal 8 karakter">
                    <div id="password-error" class="hidden text-red-600 text-sm mt-1"></div>
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500" placeholder="Ulangi password di atas">
                </div>

                <!-- Tombol Submit -->
                <div class="pt-4">
                    <button type="submit" id="registerButton" data-original-text="Buat Akun" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-sky-600 hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 transition-colors duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                        Buat Akun
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

{{-- Script Anda akan berjalan dengan benar sekarang --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    const registerButton = document.getElementById('registerButton');
    // SEKARANG 'togglePassword' SUDAH ADA DI HTML
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    // Toggle password visibility
    if (togglePassword) { // Menambahkan pengecekan untuk keamanan
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            const icon = this.querySelector('svg');
            if (type === 'text') {
                // Ikon "mata tercoret"
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
            } else {
                // Ikon "mata"
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        });
    }

    // Handle form submission
    if (registerForm) { // Menambahkan pengecekan untuk keamanan
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            clearErrors();
            setLoading(registerButton, true);

            const formData = new FormData(registerForm);
            const requestBody = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify(requestBody)
                });

                const data = await response.json();

                if (response.ok) {
                    localStorage.setItem('auth_token', data.token);
                    localStorage.setItem('user', JSON.stringify(data.user));
                    showAlert('Registrasi berhasil! Mengalihkan ke dashboard...', 'success');
                    setTimeout(() => {
                        window.location.href = '/siswa/dashboard';
                    }, 1500);
                } else {
                    if (response.status === 422 && data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            const errorElement = document.getElementById(`${field}-error`);
                            if (errorElement) {
                                errorElement.textContent = data.errors[field][0];
                                errorElement.classList.remove('hidden');
                            }
                        });
                    } else {
                        showAlert(data.message || 'Terjadi kesalahan saat mendaftar', 'error');
                    }
                }
            } catch (error) {
                console.error('Register error:', error);
                showAlert('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
            } finally {
                // Pastikan button di-pass, bukan null
                if(registerButton) {
                    setLoading(registerButton, false);
                }
            }
        });
    }

    function clearErrors() {
        const errorElements = document.querySelectorAll('[id$="-error"]');
        errorElements.forEach(element => {
            element.classList.add('hidden');
            element.textContent = '';
        });
    }
});
</script>
@endpush
