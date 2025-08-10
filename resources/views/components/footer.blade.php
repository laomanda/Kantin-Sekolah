{{-- Pastikan Font Awesome sudah terpasang di layout utama Anda --}}
@extends('components.icon')

<footer class="bg-white pt-16 pb-6 font-poppins">
    <div class="container mx-auto px-4">

        <!-- Garis Aksen Tema "Sky" -->
        <div class="w-24 h-1 bg-gradient-to-r from-sky-400 to-blue-500 mb-8 rounded-full"></div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- Kolom Brand & Sosial Media -->
            <div class="lg:col-span-2">
                <div class="flex items-center space-x-3 mb-4">
                    <!-- Logo Icon dengan tema baru -->
                    <div class="w-12 h-12 bg-sky-500 rounded-lg flex items-center justify-center shadow">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">Kantin Fintech</h3>
                        <p class="text-sm text-gray-500">SMKN 64 Jakarta</p>
                    </div>
                </div>
                <p class="text-gray-600 mb-6 max-w-md">
                    Platform digital untuk manajemen kantin sekolah yang modern, aman, dan efisien.
                </p>
                <!-- Ikon Sosial Media yang Baru -->
                <div class="flex space-x-4">
                    <a href="https://wa.me/62xxxxxxxxxx" target="_blank" aria-label="WhatsApp" class="flex items-center justify-center w-10 h-10 bg-gray-100 rounded-full text-gray-600 hover:bg-green-500 hover:text-white transition-all duration-300">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                    </a>
                    <a href="#" aria-label="Instagram" class="flex items-center justify-center w-10 h-10 bg-gray-100 rounded-full text-gray-600 hover:bg-pink-500 hover:text-white transition-all duration-300">
                        <i class="fa-brands fa-instagram text-xl"></i>
                    </a>
                    <a href="#" aria-label="Website" class="flex items-center justify-center w-10 h-10 bg-gray-100 rounded-full text-gray-600 hover:bg-sky-500 hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-globe text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Kolom Navigasi -->
            <div>
                <h4 class="text-md font-semibold text-slate-800 mb-4 tracking-wider uppercase">Navigasi</h4>
                <ul class="space-y-3">
                    <li><a href="#" class="text-gray-600 hover:text-sky-500 hover:underline underline-offset-4 transition-colors duration-200">Tentang Kami</a></li>
                    <li><a href="#" class="text-gray-600 hover:text-sky-500 hover:underline underline-offset-4 transition-colors duration-200">Cara Kerja</a></li>
                    <li><a href="#" class="text-gray-600 hover:text-sky-500 hover:underline underline-offset-4 transition-colors duration-200">Kontak</a></li>
                    <li><a href="#" class="text-gray-600 hover:text-sky-500 hover:underline underline-offset-4 transition-colors duration-200">FAQ</a></li>
                </ul>
            </div>

            <!-- Kolom Legal -->
            <div>
                <h4 class="text-md font-semibold text-slate-800 mb-4 tracking-wider uppercase">Legal</h4>
                <ul class="space-y-3">
                    <li><a href="#" class="text-gray-600 hover:text-sky-500 hover:underline underline-offset-4 transition-colors duration-200">Kebijakan Privasi</a></li>
                    <li><a href="#" class="text-gray-600 hover:text-sky-500 hover:underline underline-offset-4 transition-colors duration-200">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="text-gray-600 hover:text-sky-500 hover:underline underline-offset-4 transition-colors duration-200">Pusat Bantuan</a></li>
                </ul>
            </div>

        </div>

        <!-- Bagian Copyright -->
        <div class="border-t border-gray-200 mt-10 pt-6 text-center">
            <p class="text-sm text-gray-500">
                © {{ date('Y') }} Kantin Fintech SMKN 64 Jakarta.
            </p>
        </div>

    </div>
</footer>
