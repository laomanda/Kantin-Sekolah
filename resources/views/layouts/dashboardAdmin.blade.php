<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Kantin Fintech</title>

    <!-- Font & Ikon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Menggunakan Font Awesome versi 6 agar lebih modern --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>   

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="h-full antialiased">
    <div class="flex h-screen bg-slate-50">

        <!-- ================== -->
        <!-- Sidebar (Diperbaiki) -->
        <!-- ================== -->
        <aside class="w-64 bg-white shadow-lg flex flex-col z-10">
            <!-- Logo Admin -->
            <div class="h-20 flex-shrink-0 flex items-center px-6 border-b border-slate-200">
                <a href="#" class="flex items-center space-x-3">
                    <div class="w-11 h-11 bg-sky-500 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-user-shield text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-bold text-slate-800">Admin Panel</h1>
                        <p class="text-xs text-gray-500">Kantin Fintech 64</p>
                    </div>
                </a>
            </div>

            <!-- Menu Navigasi Utama -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                @yield('sidebar-menu')
            </nav>

            <!-- Bagian Bawah Sidebar: User & Logout -->
            <div class="p-4 border-t border-slate-200 flex-shrink-0">
                 <div class="flex items-center mb-4">
                    <div id="user-initial" class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center font-bold flex-shrink-0">A</div>
                    <div class="ml-3">
                        <p id="user-username" class="font-semibold text-sm text-slate-800 truncate">Memuat...</p>
                        <p id="user-role" class="text-xs text-gray-500 capitalize">Administrator</p>
                    </div>
                </div>
                <button id="logout-btn" class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i>
                    Logout
                </button>
            </div>
        </aside>

        <!-- ============================ -->
        <!-- Main Content Area (Diperbaiki) -->
        <!-- ============================ -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header Utama (Sekarang hanya berisi judul halaman) -->
            <header class="bg-white border-b border-slate-200 flex-shrink-0">
                <div class="flex items-center justify-between h-20 px-6 md:px-8">
                    <h1 id="page-title" class="text-2xl font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                    {{-- Di masa depan, di sini bisa ditambahkan notifikasi atau search bar global --}}
                </div>
            </header>

            <!-- Konten Scrollable -->
            <main id="content" class="flex-1 overflow-x-hidden overflow-y-auto p-6 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Toast container untuk notifikasi, jika diperlukan --}}
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2 w-80"></div>

    @stack('scripts')
</body>
</html>
