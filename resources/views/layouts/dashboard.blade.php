<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Title akan diambil dari setiap halaman anak, dengan fallback default --}}
    <title>@yield('title', 'Dashboard - Kantin Fintech')</title>

    <!-- Font Poppins (Bisa dipindahkan ke file CSS utama jika diinginkan) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite akan menangani kompilasi CSS dan JS dari folder resources -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- CSRF Token untuk keamanan, terutama jika menggunakan form web biasa -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        /* Mengaplikasikan font secara global */
        body {
            font-family: 'Poppins', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>

    {{-- Memberikan slot untuk CSS tambahan per halaman jika diperlukan --}}
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">

    {{--
      CATATAN:
      - Kita TIDAK menyertakan @include('components.navigation') di sini.
      - Setiap halaman anak (seperti siswa/dashboard.blade.php) akan bertanggung jawab
        untuk membuat header-nya sendiri (header dengan tombol logout, dll).
    --}}

    <!-- Konten Utama Aplikasi -->
    <div id="app">
        <main>
            @yield('content')
        </main>
    </div>

    {{--
      - Footer biasanya tidak ditampilkan di halaman dashboard internal.
      - Jika ingin, bisa diaktifkan kembali.
    --}}
    {{-- @include('components.footer') --}}

    {{-- Memberikan slot untuk skrip JavaScript tambahan per halaman --}}
    @stack('scripts')
</body>
</html>
