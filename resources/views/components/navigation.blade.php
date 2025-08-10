{{-- resources/views/components/navigation.blade.php --}}
<nav x-data="{ userMenuOpen: false, mobileMenuOpen: false }" class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <!-- Logo Section -->
            <a href="/" class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-sky-500 rounded-lg flex items-center justify-center shadow">
                     <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <div><h1 class="text-xl font-bold text-slate-800">Kantin Fintech</h1><p class="text-xs text-slate-500 font-medium">SMKN 64 Jakarta</p></div>
            </a>

            <!-- Right side: User Menu / Guest Buttons (Akan diisi oleh JS) -->
            <div class="hidden md:flex items-center space-x-4" id="nav-right-side">
                {{-- Default untuk pengguna yang belum login --}}
                <a href="/login" class="px-5 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100 transition-colors">Login</a>
                <a href="/register" class="px-5 py-2 rounded-lg text-sm font-semibold text-white bg-sky-500 hover:bg-sky-600 shadow-sm transition-colors">Register</a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-md text-slate-500 hover:text-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path :class="{'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path><path :class="{'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="md:hidden border-t border-gray-200"
         id="mobile-menu"
         style="display: none;">

        {{-- Divider --}}
        <div class="border-t border-gray-200"></div>

        {{-- Bagian ini harus mencerminkan #nav-right-side (Login/Register atau Menu User) --}}
        <div class="px-2 py-3">
             <a href="/register" class="block w-full text-center px-4 py-2.5 rounded-lg text-base font-semibold text-white bg-sky-500 hover:bg-sky-600 shadow-sm transition-colors mb-2">Register</a>
             <a href="/login" class="block w-full text-center px-4 py-2 rounded-lg text-base font-semibold text-slate-700 hover:bg-slate-100 transition-colors">Login</a>
        </div>
    </div>
</nav>
