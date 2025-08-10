<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Kantin Fintech</title>

    <!-- Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets (Tailwind CSS & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 20px;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar Navigasi Kiri -->
        <aside class="w-64 bg-white shadow-xl flex flex-col sidebar-scroll overflow-y-auto">
            <!-- Logo -->
            <div class="h-20 flex items-center justify-center border-b-2 border-sky-500 flex-shrink-0">
                <a href="#" class="flex items-center space-x-2">
                    <div class="w-12 h-12 bg-sky-500 rounded-lg flex items-center justify-center shadow">
                        <i class="fas fa-shopping-cart text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">Kantin Fintech</h1>
                        <p class="text-sm text-gray-600">SMKN 64 Jakarta</p>
                    </div>
                </a>
            </div>


            <!-- Menu Navigasi -->
            <nav class="flex-1 px-4 py-6">
                @yield('sidebar-menu')
            </nav>

            <!-- Info Pengguna & Tombol Logout -->
            <div class="p-4 border-t flex-shrink-0">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-sky-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                        <span id="user-initial">U</span>
                    </div>
                    <div class="ml-3">
                        <p id="user-username" class="text-sm font-semibold text-gray-800">Memuat...</p>
                        <p id="user-role" class="text-xs text-gray-500 capitalize">Kantin</p>
                    </div>
                </div>
                <button id="logout-btn"
                    class="w-full mt-4 flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m-4 4H3"></path>
                    </svg>
                    Logout
                </button>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header Atas -->
            <header class="bg-white shadow-md border-b">
                <div class="flex items-center justify-between h-20 px-8">
                    <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                </div>
            </header>

            <!-- Konten Halaman -->
            <main id="content" class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
