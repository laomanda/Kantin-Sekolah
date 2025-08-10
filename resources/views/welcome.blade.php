@extends('layouts.app')

@section('title', 'Kantin Fintech - Solusi Kantin Digital Modern SMKN 64 Jakarta')

@section('content')

    <!-- ============================================ -->
    <!-- Hero Section -->
    <!-- ============================================ -->
        <!-- ============================================ -->
    <!-- Hero Section -->
    <!-- ============================================ -->
    <section class="bg-white overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center min-h-screen lg:min-h-0 lg:py-28">

                <!-- Kolom Teks & CTA (Sudah bagus dan tidak perlu diubah) -->
                <div class="text-center lg:text-left pt-20 lg:pt-0 z-10">
                    <p class="text-base font-semibold text-sky-500 tracking-wider uppercase">KANTIN FINTECH SMKN 64</p>
                    <h1 class="mt-4 text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight">
                        Cara Baru Bertransaksi di Kantin Sekolah
                    </h1>
                    <p class="mt-6 text-lg text-gray-600 max-w-xl mx-auto lg:mx-0">
                        Platform digital terintegrasi yang menghadirkan kemudahan, kecepatan, dan transparansi untuk semua aktivitas di kantin sekolah Anda.
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-7 py-3 font-semibold rounded-lg text-white bg-sky-500 hover:bg-sky-600 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            Mulai Sekarang <i class="fa-solid fa-arrow-right ml-2"></i>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-7 py-3 font-semibold rounded-lg text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors duration-300">
                            Masuk
                        </a>
                    </div>
                </div>

                <!-- ======== BAGIAN YANG DIGANTI ======== -->
                <!-- Kolom Ilustrasi Abstrak dan Simbolis -->
                <div class="hidden lg:flex items-center justify-center relative h-96">

                    <!-- Lingkaran Latar Belakang Utama -->
                    <div class="absolute w-96 h-96 bg-sky-100/60 rounded-full"></div>

                    <!-- Kartu Ikon Utama (Logo di Tengah) -->
                    <div class="group relative w-32 h-32 bg-sky-500 rounded-2xl shadow-xl flex items-center justify-center transform transition-transform duration-500 hover:scale-110">
                        <i class="fa-solid fa-wallet text-5xl text-white"></i>
                    </div>

                    <!-- Ikon Satelit 1 (Makanan) -->
                    <div class="absolute top-0 left-10 transform transition-transform duration-500 group-hover:rotate-12 group-hover:scale-110">
                         <div class="w-20 h-20 bg-white rounded-2xl shadow-lg flex items-center justify-center">
                             <i class="fa-solid fa-burger text-3xl text-orange-600"></i>
                         </div>
                    </div>

                    <!-- Ikon Satelit 2 (Keamanan) -->
                    <div class="absolute top-1/3 -right-5 transform transition-transform duration-500 group-hover:-translate-x-4 group-hover:scale-110">
                         <div class="w-24 h-24 bg-white rounded-2xl shadow-lg flex items-center justify-center">
                             <i class="fa-solid fa-shield-halved text-4xl text-green-500"></i>
                         </div>
                    </div>

                    <!-- Ikon Satelit 3 (Laporan) -->
                    <div class="absolute -bottom-8 left-1/4 transform transition-transform duration-500 group-hover:translate-y-4 group-hover:scale-110">
                         <div class="w-20 h-20 bg-white rounded-2xl shadow-lg flex items-center justify-center">
                             <i class="fa-solid fa-receipt text-3xl text-purple-500"></i>
                         </div>
                    </div>

                </div>
                <!-- ======== AKHIR BAGIAN YANG DIGANTI ======== -->

            </div>
        </div>
    </section>

    <!-- ================================================== -->
    <!-- Section "Kenapa Memilih Kami?" -->
    <!-- ================================================== -->
    <section class="bg-slate-50 py-20 lg:py-28">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-800">Kenapa Memilih Kantin Fintech?</h2>
                <p class="mt-4 text-lg text-gray-600">
                    Kami bukan sekadar aplikasi pembayaran. Kami adalah ekosistem lengkap yang memberikan nilai lebih bagi seluruh warga sekolah.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Fitur 1: Aman & Terpercaya -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-start space-x-6">
                    <div class="flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-sky-100">
                        <i class="fa-solid fa-shield-halved text-3xl text-sky-600"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-slate-800">Aman & Terpercaya</h3>
                        <p class="mt-2 text-gray-600">Setiap transaksi dilindungi oleh enkripsi standar perbankan.</p>
                    </div>
                </div>

                <!-- Fitur 2: Cepat & Efisien -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-start space-x-6">
                    <div class="flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-sky-100">
                        <i class="fa-solid fa-bolt text-3xl text-sky-600"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-slate-800">Cepat & Efisien</h3>
                        <p class="mt-2 text-gray-600">Kurangi waktu antre dan percepat layanan di kantin secara drastis.</p>
                    </div>
                </div>

                <!-- Fitur 3: Laporan Detail -->
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-start space-x-6">
                    <div class="flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-sky-100">
                        <i class="fa-solid fa-file-invoice-dollar text-3xl text-sky-600"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-slate-800">Laporan Detail</h3>
                        <p class="mt-2 text-gray-600">Orang tua dan pengelola kantin dapat memantau setiap transaksi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================================================== -->
    <!-- Cara Kerja Section dengan Garis Penghubung -->
    <!-- ==================================================== -->
    <section class="bg-white py-20 lg:py-28">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-800">Mulai dalam 3 Langkah Mudah</h2>
                <p class="mt-4 text-lg text-gray-600">
                    Proses yang dirancang agar intuitif dan tidak merepotkan bagi pengguna baru.
                </p>
            </div>

            <div class="relative grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-12">
                <!-- Garis Penghubung (Hanya di Desktop) -->
                <div class="absolute top-8 left-0 w-full h-px bg-slate-200 hidden md:block"></div>

                <!-- Langkah 1 -->
                <div class="relative text-center">
                    <div class="relative inline-block">
                        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-white border-2 border-slate-200 text-xl font-bold text-sky-500 mx-auto">1</div>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-800 mt-6">Daftar Akun</h3>
                    <p class="mt-2 text-gray-600">Buat akun pribadi Anda kurang dari 2 menit.</p>
                </div>
                <!-- Langkah 2 -->
                <div class="relative text-center">
                    <div class="relative inline-block">
                        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-white border-2 border-slate-200 text-xl font-bold text-sky-500 mx-auto">2</div>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-800 mt-6">Isi Saldo</h3>
                    <p class="mt-2 text-gray-600">Top up saldo Anda melalui berbagai metode yang aman.</p>
                </div>
                <!-- Langkah 3 -->
                <div class="relative text-center">
                    <div class="relative inline-block">
                        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-white border-2 border-slate-200 text-xl font-bold text-sky-500 mx-auto">3</div>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-800 mt-6">Mulai Transaksi</h3>
                    <p class="mt-2 text-gray-600">Nikmati kemudahan jajan tanpa uang tunai di kantin.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- Final CTA Section -->
    <!-- ============================================ -->
    <section class="bg-slate-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="relative bg-gradient-to-r from-sky-500 to-blue-600 rounded-2xl shadow-xl overflow-hidden">
                <div class="absolute -bottom-16 -right-10 w-48 h-48 bg-white opacity-10 rounded-full"></div>
                <div class="absolute -top-16 -left-10 w-48 h-48 bg-white opacity-10 rounded-full"></div>
                <div class="relative text-center p-12 lg:p-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                        Jadilah Bagian dari Modernisasi Kantin
                    </h2>
                    <p class="text-lg text-sky-100 mb-8 max-w-2xl mx-auto">
                        Tingkatkan pengalaman bertransaksi di lingkungan sekolah. Daftar sekarang dan rasakan perbedaannya.
                    </p>
                    <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-8 py-3 font-semibold rounded-lg text-sky-600 bg-white hover:bg-slate-100 shadow-sm hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                        Daftar Gratis
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
