@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa - Kantin Fintech')

@section('content')
    <header class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Siswa Dashboard</h1>
                <p class="text-sm text-gray-500">Kantin Fintech SMKN 64 Jakarta</p>
            </div>
            <button id="logout-button" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout
            </button>
        </div>
    </header>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Selamat Datang, <span id="nama-siswa">Memuat...</span>!</h1>
                <p class="text-gray-600 mt-1">Lihat ringkasan aktivitasmu dan pilih jajanan favoritmu.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                {{-- Kartu Saldo Utama --}}
                <div class="lg:col-span-2">
                    <div class="bg-gradient-to-br from-sky-500 to-blue-600 rounded-2xl shadow-lg p-8 text-white">
                        <h2 class="text-sm font-semibold text-sky-100 uppercase tracking-wider">Saldo Wallet Anda</h2>
                        <div id="saldo-wallet" class="text-5xl font-extrabold mt-2 mb-4">Memuat...</div>
                        <div class="flex items-center space-x-4">
                            <button id="topup-main-button" class="inline-flex items-center px-6 py-3 border rounded-lg font-semibold text-sky-600 bg-white hover:bg-sky-50 transition-transform transform hover:scale-105">Top Up Saldo</button>
                            <button id="withdrawal-main-button" class="inline-flex items-center px-6 py-3 border border-sky-200 rounded-lg font-semibold text-white bg-sky-500/50 hover:bg-sky-400/50 transition-transform transform hover:scale-105">Tarik Dana</button>
                        </div>
                    </div>
                </div>
                {{-- Pemasukan & Pengeluaran Harian --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase">Pemasukan Hari Ini</h3>
                        <p id="pemasukan-harian" class="text-3xl font-bold text-green-500 mt-2">Rp 0</p>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-slate-100">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase">Pengeluaran Hari Ini</h3>
                        <p id="pengeluaran-harian" class="text-3xl font-bold text-red-500 mt-2">Rp 0</p>
                    </div>
                </div>
            </div>

            {{-- Section Jajanan --}}
            <div class="mb-8">
                {{-- Flex container untuk menyejajarkan judul dan tombol --}}
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold text-gray-900">Jajanan Hari Ini</h2>
                    {{-- Tombol Navigasi Baru Ditambahkan Di Sini --}}
                    <a href="{{ route('siswa.jajanan') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-sky-700 bg-sky-100 hover:bg-sky-200 transition-colors">
                        Lihat Semua
                        <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </div>
                <div id="barang-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    {{-- Konten diisi oleh JS, placeholder dijaga --}}
                    <div class="col-span-full text-center py-12"><p class="text-gray-500">Memuat jajanan...</p></div>
                </div>
            </div>

            {{-- Section Aktivitas Terakhir --}}
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Aktivitas Terakhir</h2>
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-100">
                    <div id="log-transaksi-container">
                        {{-- Konten diisi oleh JS, placeholder dijaga --}}
                        <div class="p-6 text-center"><p class="text-gray-500">Memuat riwayat...</p></div>
                    </div>
                    <div id="load-more-container" class="p-4 text-center hidden border-t border-slate-100">
                        <button id="load-more-button" class="px-6 py-2 bg-slate-100 text-slate-800 font-semibold rounded-lg hover:bg-slate-200 transition-colors">Lihat Lebih Banyak</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODALS --}}
    <div id="purchase-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 z-50 overflow-y-auto"><div class="relative mx-auto my-12 p-6 border w-full max-w-lg shadow-lg rounded-2xl bg-white"><div class="flex justify-between items-start mb-4"><div><h3 class="text-xl font-bold text-gray-900">Konfirmasi Pembelian</h3><p id="purchase-item-name" class="text-sm text-gray-500"></p></div><button id="purchase-close-btn" class="p-2 rounded-full hover:bg-gray-200 text-2xl leading-none">×</button></div><div class="flex items-center justify-between border-t border-b py-4 my-4"><p class="font-semibold">Jumlah Beli:</p><div class="flex items-center space-x-3"><button id="quantity-decrease" class="p-1 w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 font-bold">-</button><span id="quantity-display" class="w-10 text-center text-lg font-semibold">1</span><button id="quantity-increase" class="p-1 w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 font-bold">+</button></div></div><div class="flex justify-between items-center text-lg font-bold"><p>Total Harga:</p><p id="purchase-total-price">Rp 0</p></div><button id="confirm-purchase-btn" class="mt-6 w-full py-3 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 disabled:bg-gray-400">Konfirmasi & Bayar</button></div></div>
    <div id="topup-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 z-50 overflow-y-auto"><div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white"><div class="mt-3 text-center"><div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100"><svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div><h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Top Up Saldo</h3><div class="mt-2 px-7 py-3"><label for="topup-amount" class="text-sm text-gray-600 text-left block">Jumlah Top Up</label><input type="number" id="topup-amount" placeholder="Contoh: 50000" min="10000" class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"><p class="text-xs text-gray-500 mt-1 text-left">Minimal top up adalah Rp 10.000.</p></div><div class="items-center px-4 py-3"><button id="modal-confirm-topup-button" class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 disabled:bg-gray-400">Ajukan Permintaan Top Up</button><button id="modal-close-topup-button" class="mt-2 px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-300 focus:outline-none">Batal</button></div></div></div></div>
    <div id="withdrawal-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 z-50 overflow-y-auto"><div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white"><div class="mt-3 text-center"><div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-200"><svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div><h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Ajukan Penarikan Dana</h3><div class="mt-2 px-7 py-3"><label for="withdrawal-amount" class="text-sm text-gray-600 text-left block">Jumlah Penarikan</label><input type="number" id="withdrawal-amount" placeholder="Contoh: 50000" min="10000" class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500"><p class="text-xs text-gray-500 mt-1 text-left">Minimal penarikan adalah Rp 10.000.</p></div><div class="items-center px-4 py-3"><button id="modal-confirm-withdrawal-button" class="px-4 py-2 bg-green-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-300 disabled:bg-gray-400">Ajukan Permintaan</button><button id="modal-close-withdrawal-button" class="mt-2 px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-300 focus:outline-none">Batal</button></div></div></div></div>

    <div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2 w-80"></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // === 1. SETUP & STATE (Tidak ada perubahan) ===
    const token = localStorage.getItem('auth_token');
    if (!token) { window.location.href = '{{ route("login") }}'; return; }
    const headers = { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json', 'Content-Type': 'application/json' };
    let barangCache = [];
    let currentPurchase = { barang: null, quantity: 1 };
    let allActivities = [];
    let currentPage = 1;
    let lastPage = 1;

    // === 2. DOM ELEMENTS (Tidak ada perubahan) ===
    const namaSiswaEl = document.getElementById('nama-siswa');
    const saldoWalletEl = document.getElementById('saldo-wallet');
    const barangContainerEl = document.getElementById('barang-container');
    const logTransaksiContainerEl = document.getElementById('log-transaksi-container');
    const loadMoreContainer = document.getElementById('load-more-container');
    const loadMoreButton = document.getElementById('load-more-button');
    const pemasukanHarianEl = document.getElementById('pemasukan-harian');
    const pengeluaranHarianEl = document.getElementById('pengeluaran-harian');
    const logoutButton = document.getElementById('logout-button');
    const purchaseModal = document.getElementById('purchase-modal');
    const purchaseCloseBtn = document.getElementById('purchase-close-btn');
    const confirmPurchaseBtn = document.getElementById('confirm-purchase-btn');
    const quantityDecreaseBtn = document.getElementById('quantity-decrease');
    const quantityIncreaseBtn = document.getElementById('quantity-increase');
    const quantityDisplay = document.getElementById('quantity-display');
    const purchaseTotalPriceEl = document.getElementById('purchase-total-price');
    const purchaseItemNameEl = document.getElementById('purchase-item-name');
    const topUpMainButton = document.getElementById('topup-main-button');
    const topupModal = document.getElementById('topup-modal');
    const topupConfirmBtn = document.getElementById('modal-confirm-topup-button');
    const topupCloseBtn = document.getElementById('modal-close-topup-button');
    const topupAmountInput = document.getElementById('topup-amount');
    const withdrawalMainButton = document.getElementById('withdrawal-main-button');
    const withdrawalModal = document.getElementById('withdrawal-modal');
    const withdrawalConfirmBtn = document.getElementById('modal-confirm-withdrawal-button');
    const withdrawalCloseBtn = document.getElementById('modal-close-withdrawal-button');
    const withdrawalAmountInput = document.getElementById('withdrawal-amount');

    // === 3. HELPER FUNCTIONS ===
    const formatCurrency = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);
    const formatDate = (date) => {
        const today = new Date();
        const yesterday = new Date();
        yesterday.setDate(yesterday.getDate() - 1);
        if (date.toDateString() === today.toDateString()) return 'Hari Ini';
        if (date.toDateString() === yesterday.toDateString()) return 'Kemarin';
        return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    };
    function showToast(message, type = 'success') {
        const toastContainer = document.getElementById('toast-container');
        const toast = document.createElement('div');
        const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
        const icon = type === 'success' ? `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>` : `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
        toast.className = `flex items-center px-4 py-3 rounded-lg text-white shadow-lg transform transition-all duration-300 opacity-0 -translate-y-2 ${bgColor}`;
        toast.innerHTML = `${icon}<span>${message}</span>`;
        toastContainer.appendChild(toast);
        setTimeout(() => { toast.classList.remove('opacity-0', '-translate-y-2'); }, 50);
        setTimeout(() => { toast.classList.add('opacity-0', 'translate-y-2'); setTimeout(() => toast.remove(), 4000); }, 3000);
    }
    const api = {
        get: async (endpoint) => { const response = await fetch(endpoint, { headers }); if (!response.ok) { const errorBody = await response.text(); throw new Error(errorBody || `HTTP error! status: ${response.status}`); } return response.json(); },
        post: async (endpoint, body) => { const response = await fetch(endpoint, { method: 'POST', headers, body: JSON.stringify(body) }); if (!response.ok) { const errorBody = await response.text(); throw new Error(errorBody || `HTTP error! status: ${response.status}`); } return response.json(); }
    };

    // === 4. RENDER & LOGIC FUNCTIONS ===
    function renderAktivitas() {
        if (allActivities.length === 0 && currentPage === 1) {
            logTransaksiContainerEl.innerHTML = `<div class="p-6 text-center"><p class="text-gray-500">Belum ada aktivitas.</p></div>`;
            loadMoreContainer.style.display = 'none';
            pemasukanHarianEl.textContent = formatCurrency(0);
            pengeluaranHarianEl.textContent = formatCurrency(0);
            return;
        }

        const groupedActivities = allActivities.reduce((acc, activity) => {
            const dateStr = new Date(activity.date).toISOString().split('T')[0];
            if (!acc[dateStr]) acc[dateStr] = [];
            acc[dateStr].push(activity);
            return acc;
        }, {});

        if (currentPage === 1) { // Hanya hitung ulang jika di halaman pertama
            const todayStr = new Date().toISOString().split('T')[0];
            let pemasukanHarian = 0;
            let pengeluaranHarian = 0;
            if (groupedActivities[todayStr]) {
                groupedActivities[todayStr].forEach(act => {
                    const amount = parseFloat(act.amount);
                    if (act.type === 'topup' && act.status === 'completed') pemasukanHarian += amount;
                    if (act.type === 'purchase') pengeluaranHarian += amount;
                    if (act.type === 'withdrawal' && act.status === 'completed') pengeluaranHarian += amount;
                });
            }
            pemasukanHarianEl.textContent = formatCurrency(pemasukanHarian);
            pengeluaranHarianEl.textContent = formatCurrency(pengeluaranHarian);
        }

        let html = '';
        if (currentPage === 1) logTransaksiContainerEl.innerHTML = ''; // Kosongkan jika render pertama

        let lastRenderedDate = logTransaksiContainerEl.dataset.lastDate || null;

        for (const dateStr in groupedActivities) {
            const date = new Date(dateStr);
            date.setMinutes(date.getMinutes() + date.getTimezoneOffset());
            const activitiesOnDate = groupedActivities[dateStr];

            if (dateStr !== lastRenderedDate) {
                html += `<div class="px-4 py-2 bg-gray-100 text-sm font-semibold text-gray-700 sticky top-0 z-10">${formatDate(date)}</div>`;
            }

            activitiesOnDate.forEach(log => {
                let icon = '', amountClass = '', amountSign = '', subDetail = '';

                switch(log.type) {
                    case 'purchase':
                        amountClass = 'text-red-600'; amountSign = '-';
                        icon = `<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>`;
                        if (log.details && log.details.length > 0) {
                            subDetail = `<ul class="mt-2 pl-6 text-xs text-gray-500 list-disc list-inside space-y-1">`;
                            log.details.forEach(d => {
                                const itemQuantity = d.quantity || d.jumlah;
                                subDetail += d.barang ? `<li>${itemQuantity} Pcs ${d.barang.nama_barang}</li>` : '<li>Detail tidak tersedia</li>';
                            });
                            subDetail += `</ul>`;
                        }
                        break;
                    case 'topup':
                        amountClass = log.status === 'completed' ? 'text-green-600' : 'text-gray-500'; amountSign = '+';
                        icon = `<svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18"></path></svg>`;
                        break;
                    case 'withdrawal':
                        amountClass = log.status === 'completed' ? 'text-yellow-600' : 'text-gray-500'; amountSign = '-';
                        icon = `<svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 17l-4 4m0 0l-4-4m4 4V3"></path></svg>`;
                        break;
                }

                html += `
                <div class="p-4 hover:bg-gray-50 transition-colors duration-150">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start">
                            <div class="mr-4 flex-shrink-0 pt-1 w-6">${icon}</div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">${log.description}</p>
                                <p class="text-sm text-gray-500">${new Date(log.date).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</p>
                                ${subDetail}
                            </div>
                        </div>
                        <p class="text-sm font-bold ${amountClass} flex-shrink-0 ml-4">${amountSign} ${formatCurrency(log.amount)}</p>
                    </div>
                </div>`;
            });
            logTransaksiContainerEl.dataset.lastDate = dateStr;
        }
        logTransaksiContainerEl.innerHTML += html;

        if (currentPage < lastPage) {
            loadMoreContainer.style.display = 'block';
        } else {
            loadMoreContainer.style.display = 'none';
        }
    }

    // === 5. PEMUATAN DATA & LOGIKA UTAMA ===
    async function loadDashboardData() {
        currentPage = 1;
        allActivities = [];
        logTransaksiContainerEl.innerHTML = `<div class="p-6 text-center"><p class="text-gray-500">Memuat riwayat...</p></div>`;

        await Promise.all([
            loadProfileAndWallet(),
            loadBarang(),
            loadAllActivities(currentPage)
        ]);
    }

    async function loadProfileAndWallet() {
        try { const data = await api.get('/api/siswa/profil'); if (data && data.siswa) { namaSiswaEl.textContent = data.siswa.nama; saldoWalletEl.textContent = data.siswa.wallet ? formatCurrency(data.siswa.wallet.saldo) : formatCurrency(0); } else { namaSiswaEl.textContent = 'Profil Tidak Ditemukan'; saldoWalletEl.textContent = 'N/A'; showToast('Profil siswa tidak terkait. Hubungi admin.', 'error'); } } catch (error) { console.error('Gagal memuat profil:', error); namaSiswaEl.textContent = 'Error'; saldoWalletEl.textContent = 'Error'; showToast('Gagal memuat data profil Anda.', 'error'); }
    }

    async function loadBarang() {
        try {
            barangCache = await api.get('/api/siswa/barang');
            barangContainerEl.innerHTML = '';

            if (!barangCache || barangCache.length === 0) {
                barangContainerEl.innerHTML = `<div class="col-span-full text-center py-12"><p class="text-gray-500">Belum ada jajanan untuk hari ini.</p></div>`;
                return;
            }

            // PERBAIKAN: Ambil hanya 5 barang pertama untuk ditampilkan di dashboard
            const barangUntukDashboard = barangCache.slice(0, 5);

            // Loop hanya melalui 5 barang tersebut
            barangUntukDashboard.forEach(barang => {
                const disabled = barang.stok === 0;
                const imageUrl = barang.image ? `/storage/${barang.image}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(barang.nama_barang)}&background=e0f2fe&color=0284c7&size=256`;

                // Desain kartu (diubah agar lebih konsisten dengan halaman jajanan)
                const cardHTML = `
                <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden flex flex-col group transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                    <div class="relative h-48 w-full">
                        <img src="${imageUrl}" alt="${barang.nama_barang}" class="h-full w-full object-cover">
                        <div class="absolute top-2 right-2 bg-white/80 backdrop-blur-sm px-2 py-1 rounded-full text-xs font-semibold text-slate-700">
                            Stok: ${barang.stok}
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-base font-bold text-slate-800 truncate" title="${barang.nama_barang}">${barang.nama_barang}</h3>
                        <div class="flex-grow"></div>
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-lg font-extrabold text-green-600">${formatCurrency(barang.harga)}</span>
                            <button class="buy-now-btn px-4 py-2 text-sm font-semibold rounded-lg transition-colors ${disabled ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-green-500 text-white hover:bg-green-600'}" data-id="${barang.id}" ${disabled ? 'disabled' : ''}>
                                ${disabled ? 'Habis' : 'Beli'}
                            </button>
                        </div>
                    </div>
                </div>`;
                barangContainerEl.innerHTML += cardHTML;
            });
        } catch (error) {
            console.error('Gagal memuat barang:', error);
            barangContainerEl.innerHTML = `<div class="col-span-full text-center py-12 text-red-500"><p>Gagal memuat daftar jajanan.</p></div>`;
        }
    }

    async function loadAllActivities(page = 1) {
        loadMoreButton.disabled = true; loadMoreButton.textContent = 'Memuat...';
        try {
            const [transaksiData, topups, withdrawals] = await Promise.all([
                api.get(`/api/siswa/transaksi?page=${page}`),
                page === 1 ? api.get('/api/siswa/topups') : Promise.resolve([]),
                page === 1 ? api.get('/api/siswa/withdrawals') : Promise.resolve([])
            ]);

            const newPurchases = (transaksiData.data || []).map(t => ({ type: 'purchase', amount: t.total, date: new Date(t.created_at), description: `Pembelian #${t.id}`, details: t.details, status: 'completed' }));

            if (page === 1) {
                const topupActivities = (topups || []).map(t => ({ type: 'topup', amount: t.jumlah, date: new Date(t.created_at), description: `Top Up #${t.id} (${t.status})`, status: t.status }));
                const withdrawalActivities = (withdrawals || []).map(w => ({ type: 'withdrawal', amount: w.jumlah, date: new Date(w.created_at), description: `Penarikan #${w.id} (${w.status})`, status: w.status }));
                allActivities = [...newPurchases, ...topupActivities, ...withdrawalActivities];
            } else {
                allActivities.push(...newPurchases);
            }

            allActivities.sort((a, b) => new Date(b.date) - new Date(a.date));
            currentPage = transaksiData.current_page;
            lastPage = transaksiData.last_page;
            renderAktivitas();
        } catch (error) { console.error('Gagal memuat aktivitas:', error); logTransaksiContainerEl.innerHTML = `<div class="p-6 text-center text-red-500"><p>Gagal memuat riwayat aktivitas.</p></div>`; } finally { loadMoreButton.disabled = false; loadMoreButton.textContent = 'Lihat Lebih Banyak'; }
    }

    function openPurchaseModal(barangId) { const barang = barangCache.find(b => b.id === barangId); if (!barang) return; currentPurchase.barang = barang; currentPurchase.quantity = 1; purchaseItemNameEl.textContent = barang.nama_barang; updatePurchaseModal(); purchaseModal.classList.remove('hidden'); }
    function updatePurchaseModal() { if (!currentPurchase.barang) return; const { barang, quantity } = currentPurchase; quantityDisplay.textContent = quantity; purchaseTotalPriceEl.textContent = formatCurrency(barang.harga * quantity); quantityDecreaseBtn.disabled = quantity <= 1; quantityIncreaseBtn.disabled = quantity >= barang.stok; }
    function changeQuantity(change) { if (!currentPurchase.barang) return; const newQuantity = currentPurchase.quantity + change; const stok = currentPurchase.barang.stok; if (newQuantity >= 1 && newQuantity <= stok) { currentPurchase.quantity = newQuantity; updatePurchaseModal(); } }
    async function handleConfirmPurchase() { if (!currentPurchase.barang) return; const itemToBuy = { barang_id: currentPurchase.barang.id, quantity: currentPurchase.quantity }; confirmPurchaseBtn.disabled = true; confirmPurchaseBtn.textContent = 'Memproses...'; try { const result = await api.post('/api/siswa/pembelian', { items: [itemToBuy] }); showToast(result.message || 'Pembelian berhasil!', 'success'); purchaseModal.classList.add('hidden'); await loadDashboardData(); } catch (error) { try { const errorData = JSON.parse(error.message); showToast(errorData.message || 'Terjadi kesalahan.', 'error'); } catch (e) { showToast('Error: Gagal memproses permintaan.', 'error'); } } finally { confirmPurchaseBtn.disabled = false; confirmPurchaseBtn.textContent = 'Konfirmasi & Bayar'; } }
    async function handleConfirmTopup() { const amount = topupAmountInput.value; if (!amount || amount < 10000) { showToast('Harap masukkan jumlah valid (minimal Rp 10.000).', 'error'); return; } topupConfirmBtn.disabled = true; topupConfirmBtn.textContent = 'Mengajukan...'; try { const result = await api.post('/api/siswa/topups', { jumlah: amount }); showToast(result.message || 'Permintaan top up berhasil diajukan!'); topupModal.classList.add('hidden'); topupAmountInput.value = ''; await loadDashboardData(); } catch (error) { try { const errorData = JSON.parse(error.message); showToast(errorData.message || 'Gagal mengajukan top up.', 'error'); } catch (e) { showToast('Error: Gagal memproses permintaan.', 'error'); } } finally { topupConfirmBtn.disabled = false; topupConfirmBtn.textContent = 'Ajukan Permintaan Top Up'; } }
    async function handleConfirmWithdrawal() { const amount = withdrawalAmountInput.value; if (!amount || amount < 10000) { showToast('Harap masukkan jumlah valid (minimal Rp 10.000).', 'error'); return; } withdrawalConfirmBtn.disabled = true; withdrawalConfirmBtn.textContent = 'Mengajukan...'; try { const result = await api.post('/api/siswa/withdrawals', { jumlah: amount }); showToast(result.message || 'Permintaan penarikan berhasil diajukan!'); withdrawalModal.classList.add('hidden'); withdrawalAmountInput.value = ''; await loadDashboardData(); } catch (error) { try { const errorData = JSON.parse(error.message); showToast(errorData.message || 'Gagal mengajukan penarikan.', 'error'); } catch (e) { showToast('Error: Saldo tidak cukup atau terjadi kesalahan.', 'error'); } } finally { withdrawalConfirmBtn.disabled = false; withdrawalConfirmBtn.textContent = 'Ajukan Permintaan'; } }
    async function handleLogout() { logoutButton.disabled = true; try { await api.post('/api/logout'); } catch(e) { console.error("Logout error, clearing session regardless.", e); } finally { localStorage.clear(); window.location.href = '{{ route("login") }}'; } }

    // === 6. EVENT LISTENERS ===
    logoutButton.addEventListener('click', handleLogout);
    loadMoreButton.addEventListener('click', () => { if (currentPage < lastPage) { loadAllActivities(currentPage + 1); } });
    barangContainerEl.addEventListener('click', (e) => { const btn = e.target.closest('.buy-now-btn'); if (btn && !btn.disabled) { openPurchaseModal(parseInt(btn.dataset.id)); } });
    purchaseCloseBtn.addEventListener('click', () => purchaseModal.classList.add('hidden'));
    confirmPurchaseBtn.addEventListener('click', handleConfirmPurchase);
    quantityDecreaseBtn.addEventListener('click', () => changeQuantity(-1));
    quantityIncreaseBtn.addEventListener('click', () => changeQuantity(1));
    topUpMainButton.addEventListener('click', () => topupModal.classList.remove('hidden'));
    topupConfirmBtn.addEventListener('click', handleConfirmTopup);
    topupCloseBtn.addEventListener('click', () => topupModal.classList.add('hidden'));
    withdrawalMainButton.addEventListener('click', () => withdrawalModal.classList.remove('hidden'));
    withdrawalConfirmBtn.addEventListener('click', handleConfirmWithdrawal);
    withdrawalCloseBtn.addEventListener('click', () => withdrawalModal.classList.add('hidden'));

    // === 7. INITIAL LOAD ===
    loadDashboardData();
});
</script>
@endpush
