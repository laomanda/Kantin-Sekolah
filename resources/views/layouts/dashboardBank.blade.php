<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Kantin Fintech</title>

    <!-- Font & Ikon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite('resources/css/app.css')
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="h-full antialiased">
    <div class="flex h-screen bg-slate-50">

        <!-- ================== -->
        <!-- Sidebar (Diperbaiki) -->
        <!-- ================== -->
        <aside class="w-64 bg-white shadow-lg flex flex-col z-10">
            <!-- Logo Bank -->
            <div class="p-6 text-left border-b border-slate-200 flex items-center space-x-3">
                <div class="w-12 h-12 bg-sky-500 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-building-columns text-2xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-base font-bold text-slate-800">Bank Fintech</h1>
                    <p class="text-xs text-gray-500">SMKN 64 Jakarta</p>
                </div>
            </div>

            <!-- Menu Navigasi Utama -->
            <nav class="flex-grow p-4">
                @yield('sidebar-menu')
            </nav>

            <!-- Bagian Bawah Sidebar: User & Logout -->
            <div class="p-4 border-t border-slate-200">
                 <div class="flex items-center mb-4">
                    <div id="user-initial" class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center font-bold flex-shrink-0">?</div>
                    <div class="ml-3">
                        <p id="user-username" class="font-semibold text-sm text-slate-800 truncate">Memuat...</p>
                        <p id="user-role" class="text-xs text-gray-500 capitalize">Bank</p>
                    </div>
                </div>
                {{-- TOMBOL LOGOUT DIPINDAHKAN KE SINI --}}
                <button id="logout-btn" class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i>
                    Logout
                </button>
            </div>
        </aside>

        <!-- ============================ -->
        <!-- Main Content Area (Header Disederhanakan) -->
        <!-- ============================ -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <!-- Header Utama (Sekarang hanya berisi judul halaman) -->
            <header class="bg-white border-b border-slate-200">
                <div class="max-w-full mx-auto px-6 py-5">
                    <h1 id="page-title" class="text-xl font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                </div>
            </header>

            <!-- Konten Scrollable -->
            <div class="flex-1 overflow-y-auto p-6 md:p-8">
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Toast container untuk notifikasi --}}
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2 w-80"></div>

    @stack('scripts')
</body>
</html>
