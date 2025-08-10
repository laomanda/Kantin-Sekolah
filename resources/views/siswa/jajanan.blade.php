@extends('layouts.jajanan') {{-- Atau layouts.app jika Anda menggunakan layout utama --}}

@section('title', 'Semua Jajanan - Kantin Fintech')

@section('content')
    <div class="bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header Halaman -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-slate-800">Galeri Jajanan</h1>
                <p class="text-md text-gray-500 mt-2">Temukan jajanan favoritmu dari semua kantin yang ada.</p>
            </div>

            <!-- Fitur Pencarian dan Filter -->
            <div
                class="bg-white rounded-xl shadow-sm p-4 mb-8 border border-slate-100 flex flex-col sm:flex-row items-center gap-4">
                <div class="flex-grow w-full flex">
                    <div class="relative flex-grow">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="search-input" placeholder="Cari nama jajanan..."
                            class="w-full pl-11 pr-4 py-3 border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 bg-white sm:text-sm transition-colors">
                    </div>
                </div>

                <div class="flex items-center gap-4 w-full sm:w-auto">
                    <select id="sort-select"
                        class="w-full sm:w-auto px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white sm:text-sm transition-colors">
                        <option value="terbaru">Urutkan: Terbaru</option>
                        <option value="termurah">Urutkan: Termurah</option>
                        <option value="termahal">Urutkan: Termahal</option>
                    </select>
                </div>
            </div>

            <!-- Kontainer untuk Kartu Produk -->
            <div id="barang-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                {{-- Placeholder akan diisi oleh JavaScript --}}
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Memuat jajanan...</p>
                </div>
            </div>

        </div>
    </div>

    {{-- Modal Pembelian (Desain disempurnakan) --}}
    <div id="purchase-modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-60 z-50 overflow-y-auto">
        <div class="relative mx-auto my-12 p-6 border-0 w-full max-w-lg shadow-xl rounded-2xl bg-white">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Konfirmasi Pembelian</h3>
                    <p id="purchase-item-name" class="text-sm text-gray-500"></p>
                </div>
                <button id="purchase-close-btn"
                    class="p-1 w-8 h-8 rounded-full hover:bg-gray-200 text-2xl leading-none flex items-center justify-center">×</button>
            </div>
            <div class="flex items-center justify-between border-t border-b py-4 my-4">
                <p class="font-semibold text-slate-700">Jumlah Beli:</p>
                <div class="flex items-center space-x-3">
                    <button id="quantity-decrease"
                        class="p-1 w-8 h-8 rounded-full bg-slate-200 hover:bg-slate-300 font-bold">-</button>
                    <span id="quantity-display" class="w-10 text-center text-lg font-semibold text-slate-800">1</span>
                    <button id="quantity-increase"
                        class="p-1 w-8 h-8 rounded-full bg-slate-200 hover:bg-slate-300 font-bold">+</button>
                </div>
            </div>
            <div class="flex justify-between items-center text-lg font-bold text-slate-800">
                <p>Total Harga:</p>
                <p id="purchase-total-price">Rp 0</p>
            </div>
            <button id="confirm-purchase-btn"
                class="mt-6 w-full py-3 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 disabled:bg-gray-400 transition-colors">Konfirmasi
                & Bayar</button>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. SETUP & STATE ---
            const token = localStorage.getItem('auth_token');
            if (!token) {
                window.location.href = '{{ route('login') }}';
                return;
            }
            const headers = { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' };

            let barangCache = [];
            let currentPurchase = { barang: null, quantity: 1 };

            // --- 2. DOM ELEMENTS ---
            const barangContainerEl = document.getElementById('barang-container');
            const searchInput = document.getElementById('search-input');
            const searchButton = document.getElementById('search-button');
            const sortSelect = document.getElementById('sort-select');
            const purchaseModal = document.getElementById('purchase-modal');
            const purchaseCloseBtn = document.getElementById('purchase-close-btn');
            const confirmPurchaseBtn = document.getElementById('confirm-purchase-btn');
            const quantityDecreaseBtn = document.getElementById('quantity-decrease');
            const quantityIncreaseBtn = document.getElementById('quantity-increase');
            const quantityDisplay = document.getElementById('quantity-display');
            const purchaseTotalPriceEl = document.getElementById('purchase-total-price');
            const purchaseItemNameEl = document.getElementById('purchase-item-name');

            // --- 3. HELPER FUNCTIONS ---
            const formatCurrency = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);

            async function apiCall(url, options = {}) {
                try {
                    const response = await fetch(url, { ...options, headers: headers });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Terjadi kesalahan pada server.');
                    return data;
                } catch (error) {
                    showToast(error.message, 'error');
                    throw error;
                }
            }

            function showToast(message, type = 'success') {
                // ... (Fungsi showToast tidak perlu diubah)
                const container = document.getElementById('toast-container'); // Pastikan elemen ini ada di layout utama
                if (!container) return;
                const toast = document.createElement('div');
                const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
                const icon = type === 'success' ?
                    `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>` :
                    `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
                toast.className = `flex items-center px-4 py-3 rounded-lg text-white shadow-lg transform transition-all duration-300 opacity-0 -translate-y-2 ${bgColor}`;
                toast.innerHTML = `${icon}<span>${message}</span>`;
                container.appendChild(toast);
                setTimeout(() => toast.classList.remove('opacity-0', '-translate-y-2'), 50);
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                }, 4000);
            }

            // --- 4. RENDER & FILTER LOGIC ---
            function renderBarang(itemsToRender) {
                if (!barangContainerEl) return;
                barangContainerEl.innerHTML = '';

                if (!itemsToRender || itemsToRender.length === 0) {
                    barangContainerEl.innerHTML = `<div class="col-span-full text-center py-16"><i class="fa-solid fa-magnifying-glass-minus text-5xl text-gray-300 mb-4"></i><p class="text-gray-500">Jajanan yang Anda cari tidak ditemukan.</p></div>`;
                    return;
                }

                itemsToRender.forEach(barang => {
                    const disabled = barang.stok === 0;
                    const imageUrl = barang.image ? `/storage/${barang.image}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(barang.nama_barang)}&background=e0f2fe&color=0284c7&size=256`;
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
            }

            function applyFilterAndSort() {
                const keyword = searchInput.value.toLowerCase();
                const sortBy = sortSelect.value;
                let filtered = [...barangCache];

                if (keyword) {
                    filtered = filtered.filter(barang => barang.nama_barang.toLowerCase().includes(keyword));
                }

                if (sortBy === 'termurah') {
                    filtered.sort((a, b) => a.harga - b.harga);
                } else if (sortBy === 'termahal') {
                    filtered.sort((a, b) => b.harga - a.harga);
                }

                renderBarang(filtered);
            }

            // --- 5. DATA LOADING & MODAL LOGIC ---
            async function loadBarang() {
                if (!barangContainerEl) return;
                try {
                    barangCache = await apiCall('/api/siswa/barang');
                    applyFilterAndSort();
                } catch (error) {
                    barangContainerEl.innerHTML = `<div class="col-span-full text-center py-16 text-red-500"><i class="fa-solid fa-circle-exclamation text-5xl text-red-300 mb-4"></i><p>Gagal memuat daftar jajanan.</p></div>`;
                }
            }

            function openPurchaseModal(barangId) {
                const barang = barangCache.find(b => b.id === barangId);
                if (!barang) return;
                currentPurchase.barang = barang;
                currentPurchase.quantity = 1;
                purchaseItemNameEl.textContent = barang.nama_barang;
                updatePurchaseModal();
                purchaseModal.classList.remove('hidden');
            }

            function updatePurchaseModal() {
                if (!currentPurchase.barang) return;
                const { barang, quantity } = currentPurchase;
                quantityDisplay.textContent = quantity;
                purchaseTotalPriceEl.textContent = formatCurrency(barang.harga * quantity);
                quantityDecreaseBtn.disabled = quantity <= 1;
                quantityIncreaseBtn.disabled = quantity >= barang.stok;
            }

            function changeQuantity(change) {
                if (!currentPurchase.barang) return;
                const newQuantity = currentPurchase.quantity + change;
                if (newQuantity >= 1 && newQuantity <= currentPurchase.barang.stok) {
                    currentPurchase.quantity = newQuantity;
                    updatePurchaseModal();
                }
            }

            async function handleConfirmPurchase() {
                if (!currentPurchase.barang) return;
                const itemToBuy = { barang_id: currentPurchase.barang.id, quantity: currentPurchase.quantity };
                confirmPurchaseBtn.disabled = true;
                confirmPurchaseBtn.textContent = 'Memproses...';
                try {
                    const options = { method: 'POST', body: JSON.stringify({ items: [itemToBuy] }), headers: { ...headers, 'Content-Type': 'application/json' } };
                    await apiCall('/api/siswa/pembelian', options);
                    showToast('Pembelian berhasil!', 'success');
                    purchaseModal.classList.add('hidden');
                    loadBarang();
                } catch (error) {
                    // Kesalahan sudah ditangani oleh apiCall, tidak perlu showToast lagi di sini.
                } finally {
                    confirmPurchaseBtn.disabled = false;
                    confirmPurchaseBtn.textContent = 'Konfirmasi & Bayar';
                }
            }

            // --- 6. EVENT LISTENERS ---
            if (searchInput) searchInput.addEventListener('input', applyFilterAndSort);
            if (sortSelect) sortSelect.addEventListener('change', applyFilterAndSort);
            if (searchButton) searchButton.addEventListener('click', applyFilterAndSort);
            if (searchInput) {
                searchInput.addEventListener('keyup', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        applyFilterAndSort();
                    }
                });
            }
            if (barangContainerEl) {
                barangContainerEl.addEventListener('click', (e) => {
                    const btn = e.target.closest('.buy-now-btn');
                    if (btn && !btn.disabled) { openPurchaseModal(parseInt(btn.dataset.id)); }
                });
            }
            if (purchaseCloseBtn) purchaseCloseBtn.addEventListener('click', () => purchaseModal.classList.add('hidden'));
            if (confirmPurchaseBtn) confirmPurchaseBtn.addEventListener('click', handleConfirmPurchase);
            if (quantityDecreaseBtn) quantityDecreaseBtn.addEventListener('click', () => changeQuantity(-1));
            if (quantityIncreaseBtn) quantityIncreaseBtn.addEventListener('click', () => changeQuantity(1));

            // --- 7. INITIAL LOAD ---
            loadBarang();
        });
    </script>
@endpush
