<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kantin Fintech SMKN 64 Jakarta')</title>

    <!-- Font & Ikon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
{{--
  STRUKTUR BARU YANG BENAR & PROFESIONAL:
  1. <html> dan <body> diberi kelas `h-full` untuk membuat fondasi setinggi layar.
  2. <body> diubah menjadi `flex flex-col` untuk menyusun elemen secara vertikal.
--}}
<body class="h-full flex flex-col antialiased">

    <!-- Header (Navbar) -->
    {{-- 'flex-shrink-0' mencegah header menyusut saat konten panjang --}}
    <header class="flex-shrink-0 z-50">
        @include('components.navigation')
    </header>

    {{-- Alert akan muncul di atas konten jika ada --}}
    @include('components.alert')

    <!-- Main Content -->
    {{--
      KUNCI UTAMA YANG MEMPERBAIKI SEMUANYA:
      Kelas `flex-grow` ini memerintahkan <main> untuk "tumbuh" dan MENGISI SEMUA RUANG KOSONG
      yang tersisa di antara header dan footer. Ini adalah solusi anti-gagal.
    --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    {{-- 'flex-shrink-0' mencegah footer menyusut --}}
    <footer class="flex-shrink-0">
        @include('components.footer')
    </footer>

    {{-- Script dimuat di akhir untuk performa yang lebih baik --}}
    @stack('scripts')
</body>
</html>
    <!-- Scripts -->
    <script>
        // CSRF Token untuk AJAX requests
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Alert handling
        function showAlert(message, type = 'success') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform transition-all duration-300 ${
                type === 'success' ? 'bg-green-500 text-white' :
                type === 'error' ? 'bg-red-500 text-white' :
                'bg-blue-500 text-white'
            }`;
            alertDiv.textContent = message;
            document.body.appendChild(alertDiv);

            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }

        // Loading state
        function setLoading(button, isLoading) {
            if (isLoading) {
                button.disabled = true;
                button.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Loading...';
            } else {
                button.disabled = false;
                button.innerHTML = button.getAttribute('data-original-text') || 'Submit';
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
