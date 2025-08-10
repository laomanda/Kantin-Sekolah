@extends('layouts.dashboardKantin')
@extends('components.icon')

@section('title', 'Dashboard Kantin')
@section('page-title', 'Manajemen Barang')

@section('sidebar-menu')
    <a href="#" id="menu-barang"
        class="flex items-center px-4 py-3 text-white bg-gradient-to-r from-blue-600 to-sky-600 rounded-lg shadow-lg">
        <i class="fas fa-box w-5 h-5 mr-3"></i>
        Manajemen Barang
    </a>

    <a href="#" id="menu-transaksi" class="flex items-center px-4 py-3 mt-4 text-gray-600 hover:bg-gray-100 rounded-lg">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
            </path>
        </svg>
        Riwayat Penjualan
    </a>
@endsection

@section('content')
    {{-- Tampilan 1: Manajemen Barang (Default) --}}
    <div id="view-barang">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">Manajemen Barang</h2>
                <p class="text-gray-600">Kelola semua barang dagangan Anda di sini.</p>
            </div>
            <button id="add-barang-btn"
                class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white font-medium rounded-lg shadow-md hover:bg-red-700 transition-transform transform hover:scale-105 w-full sm:w-auto"><svg
                    class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>Tambah Barang</button>
        </div>
        <div class="mb-4">
            <form id="search-barang-form" class="flex items-center gap-2">
                <input type="text" id="search-barang-input" placeholder="Cari nama barang..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">Cari</button>
                <button type="reset" id="reset-barang-search"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</button>
            </form>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 flex items-center">
                <div class="bg-blue-100 p-4 rounded-full mr-4"><svg class="w-6 h-6 text-blue-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg></div>
                <div>
                    <p class="text-sm text-gray-500">Total Barang</p>
                    <p id="total-barang" class="text-2xl font-bold text-gray-900">0</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 flex items-center">
                <div class="bg-yellow-100 p-4 rounded-full mr-4"><svg class="w-6 h-6 text-yellow-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z">
                        </path>
                    </svg></div>
                <div>
                    <p class="text-sm text-gray-500">Stok Menipis (<10)</p>
                            <p id="stok-menipis" class="text-2xl font-bold text-gray-900">0</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 flex items-center">
                <div class="bg-green-100 p-4 rounded-full mr-4"><svg class="w-6 h-6 text-green-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg></div>
                <div>
                    <p class="text-sm text-gray-500">Total Semua Stok</p>
                    <p id="total-stok" class="text-2xl font-bold text-gray-900">0</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody id="barang-table-body"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tampilan 2: Riwayat Transaksi (Hidden) --}}
    <div id="view-transaksi" class="hidden">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">Riwayat Transaksi Penjualan</h2>
                <p class="text-gray-600">Semua transaksi penjualan yang telah terjadi di kantin Anda.</p>
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                <button id="export-all-pdf-btn"
                    class="flex-1 sm:flex-none inline-flex items-center px-4 py-2.5 bg-emerald-600 text-white font-medium rounded-lg shadow-md hover:bg-emerald-700 transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </button>
                <button id="print-all-btn"
                    class="flex-1 sm:flex-none inline-flex items-center px-4 py-2.5 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Print
                </button>
            </div>
        </div>
        <div class="mb-4">
            <form id="search-transaksi-form" class="flex items-center gap-2">
                <input type="text" id="search-transaksi-input" placeholder="Cari nama siswa atau ID transaksi..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">Cari</button>
                <button type="reset" id="reset-transaksi-search"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</button>
            </form>
        </div>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama
                                Siswa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="transaksi-table-body"></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODALS --}}
    <div id="barang-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 z-50 overflow-y-auto">
        <div class="relative mx-auto my-12 p-6 border w-full max-w-lg shadow-lg rounded-2xl bg-white">
            <form id="barang-form">
                <h3 id="modal-title" class="text-xl font-bold text-gray-900 mb-6"></h3>
                <div class="space-y-4">
                    <div><label for="nama_barang" class="block text-sm font-medium text-gray-700">Nama
                            Barang</label><input type="text" id="nama_barang" name="nama_barang" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div><label for="harga" class="block text-sm font-medium text-gray-700">Harga
                                (Rp)</label><input type="number" id="harga" name="harga" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                        </div>
                        <div><label for="stok" class="block text-sm font-medium text-gray-700">Stok</label><input
                                type="number" id="stok" name="stok" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                        </div>
                    </div>
                    <div><label for="image" class="block text-sm font-medium text-gray-700">Gambar Barang</label><input
                            type="file" id="image" name="image" accept="image/png, image/jpeg, image/gif"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah gambar.</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-4 mt-8"><button type="button" id="modal-cancel-btn"
                        class="px-4 py-2 bg-gray-200 text-gray-800 font-medium rounded-md hover:bg-gray-300">Batal</button><button
                        type="submit" id="modal-save-btn"
                        class="px-4 py-2 bg-red-600 text-white font-medium rounded-md hover:bg-red-700 disabled:bg-gray-400">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="transaksi-detail-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-75 z-50 overflow-y-auto">
        <div class="relative mx-auto my-12 p-6 border w-full max-w-md shadow-lg rounded-2xl bg-white">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Detail Transaksi #<span id="detail-transaksi-id"></span></h3>
            <div id="detail-item-list" class="space-y-2 border-t border-b py-4 my-4"></div>
            <div class="flex justify-between items-center font-bold">
                <p>Total</p>
                <p id="detail-total-harga"></p>
            </div>
            <div class="flex gap-2 mt-6">
                <button id="export-single-pdf-btn"
                    class="flex-1 px-4 py-2 bg-emerald-600 text-white font-medium rounded-md hover:bg-emerald-700">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </button>
                <button id="detail-close-btn"
                    class="flex-1 px-4 py-2 bg-gray-200 text-gray-800 font-medium rounded-md hover:bg-gray-300">Tutup</button>
            </div>
        </div>
    </div>

    <div id="delete-confirm-modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-60 z-50 overflow-y-auto">
        <div class="relative top-20 mx-auto p-6 border-0 w-full max-w-md shadow-xl rounded-2xl bg-white">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fa-solid fa-triangle-exclamation text-2xl text-red-600"></i>
                </div>
                <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Konfirmasi Penghapusan</h3>
                <div class="mt-2 px-2 py-3">
                    <p class="text-sm text-gray-500">
                        Apakah Anda yakin ingin menghapus barang <strong id="delete-item-name"
                            class="font-semibold text-gray-800"></strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="px-2 py-3 space-y-2">
                    <button id="modal-confirm-delete-btn" data-id=""
                        class="px-4 py-2.5 bg-red-600 text-white text-base font-semibold rounded-lg w-full shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors">
                        Ya, Hapus Barang
                    </button>
                    <button id="modal-cancel-delete-btn"
                        class="px-4 py-2.5 bg-slate-100 text-slate-800 text-base font-medium rounded-lg w-full shadow-sm hover:bg-slate-200 focus:outline-none transition-colors">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden print template -->
    <div id="print-template" class="hidden">
        <div class="print-content">
            <style>
                @media print {
                    body * { visibility: hidden; }
                    .print-content, .print-content * { visibility: visible; }
                    .print-content { position: absolute; left: 0; top: 0; width: 100%; }
                    .no-print { display: none !important; }
                    .page-break { page-break-after: always; }
                    table { border-collapse: collapse; width: 100%; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f5f5f5; font-weight: bold; }
                    .header { text-align: center; margin-bottom: 30px; }
                    .company-info { margin-bottom: 20px; }
                    .summary-stats { display: flex; justify-content: space-around; margin: 20px 0; }
                    .summary-card { text-align: center; padding: 15px; border: 1px solid #ddd; border-radius: 8px; }
                }

                .print-only { display: none; }
                @media print {
                    .print-only { display: block; }
                }
            </style>
            <div id="print-header">
                <div class="header">
                    <h1 style="margin: 0; color: #333; font-size: 28px;">LAPORAN TRANSAKSI KANTIN</h1>
                    <div class="company-info" style="margin-top: 15px;">
                        <p style="margin: 5px 0; font-size: 16px;"><strong>SMKN 64 Jakarta</strong></p>
                        <p style="margin: 5px 0; font-size: 14px;">Periode: <span id="print-period"></span></p>
                        <p style="margin: 5px 0; font-size: 14px;">Dicetak: <span id="print-date"></span></p>
                    </div>
                </div>
            </div>
            <div id="print-summary" class="summary-stats">
                <div class="summary-card">
                    <h3 style="margin: 0; color: #2563eb;">Total Transaksi</h3>
                    <p style="margin: 5px 0; font-size: 24px; font-weight: bold;" id="summary-total-transaksi">0</p>
                </div>
                <div class="summary-card">
                    <h3 style="margin: 0; color: #059669;">Total Pendapatan</h3>
                    <p style="margin: 5px 0; font-size: 24px; font-weight: bold;" id="summary-total-pendapatan">Rp 0</p>
                </div>
                <div class="summary-card">
                    <h3 style="margin: 0; color: #dc2626;">Rata-rata per Transaksi</h3>
                    <p style="margin: 5px 0; font-size: 24px; font-weight: bold;" id="summary-rata-rata">Rp 0</p>
                </div>
            </div>
            <div id="print-table-container"></div>
        </div>
    </div>

    <div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2 w-80"></div>
@endsection

@push('scripts')
    <!-- Include jsPDF and html2canvas for PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. OTENTIKASI & INISIALISASI ---
            const token = localStorage.getItem('auth_token');
            const user = JSON.parse(localStorage.getItem('user'));
            if (!token || !user || !user.role || user.role.name !== 'kantin') {
                localStorage.clear();
                window.location.href = '{{ route('login') }}';
                return;
            }

            const headers = {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            };
            let barangDataCache = [];
            let transaksiDataCache = [];
            let editingBarangId = null;
            let currentDetailTransaksi = null; // Store current transaction detail for PDF export

            // --- 2. DOM ELEMENTS ---
            const viewBarang = document.getElementById('view-barang');
            const viewTransaksi = document.getElementById('view-transaksi');
            const menuBarang = document.getElementById('menu-barang');
            const menuTransaksi = document.getElementById('menu-transaksi');
            const barangTableBody = document.getElementById('barang-table-body');
            const addBarangBtn = document.getElementById('add-barang-btn');
            const barangModal = document.getElementById('barang-modal');
            const barangModalTitle = document.getElementById('modal-title');
            const barangForm = document.getElementById('barang-form');
            const barangModalCancelBtn = document.getElementById('modal-cancel-btn');
            const barangModalSaveBtn = document.getElementById('modal-save-btn');
            const transaksiTableBody = document.getElementById('transaksi-table-body');
            const detailModal = document.getElementById('transaksi-detail-modal');
            const detailCloseBtn = document.getElementById('detail-close-btn');
            const searchBarangForm = document.getElementById('search-barang-form');
            const searchBarangInput = document.getElementById('search-barang-input');
            const searchTransaksiForm = document.getElementById('search-transaksi-form');
            const searchTransaksiInput = document.getElementById('search-transaksi-input');
            const deleteConfirmModal = document.getElementById('delete-confirm-modal');
            const deleteConfirmBtn = document.getElementById('modal-confirm-delete-btn');
            const deleteCancelBtn = document.getElementById('modal-cancel-delete-btn');
            const deleteItemNameEl = document.getElementById('delete-item-name');

            // PDF Export Elements
            const exportAllPdfBtn = document.getElementById('export-all-pdf-btn');
            const printAllBtn = document.getElementById('print-all-btn');
            const exportSinglePdfBtn = document.getElementById('export-single-pdf-btn');

            // --- 3. HELPER FUNCTIONS ---
            const formatCurrency = (n) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(n);
            const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            function showToast(message, type = 'success') {
                const container = document.getElementById('toast-container');
                if (!container) return;
                const toast = document.createElement('div');
                const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
                const icon = type === 'success' ?
                    `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>` :
                    `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
                toast.className =
                    `flex items-center px-4 py-3 rounded-lg text-white shadow-lg transform transition-all duration-300 opacity-0 -translate-y-2 ${bgColor}`;
                toast.innerHTML = `${icon}<span>${message}</span>`;
                container.appendChild(toast);
                setTimeout(() => toast.classList.remove('opacity-0', '-translate-y-2'), 50);
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                }, 4000);
            }

            async function handleLogout() {
                try {
                    await fetch('/api/logout', {
                        method: 'POST',
                        headers
                    });
                } catch (e) {
                    console.error('Logout failed:', e);
                } finally {
                    localStorage.clear();
                    window.location.href = '{{ route('login') }}';
                }
            }

            // --- 4. PDF GENERATION FUNCTIONS ---
            function generateSummaryStats(transaksiList) {
                const totalTransaksi = transaksiList.length;
                const totalPendapatan = transaksiList.reduce((sum, trx) => sum + parseFloat(trx.total || 0), 0);
                const rataRata = totalTransaksi > 0 ? totalPendapatan / totalTransaksi : 0;

                return {
                    totalTransaksi,
                    totalPendapatan,
                    rataRata
                };
            }

            function createPrintContent(transaksiList, title = 'Semua Transaksi', isDetailView = false) {
                const stats = generateSummaryStats(transaksiList);
                const currentDate = new Date();
                const dateRange = transaksiList.length > 0 ?
                    `${formatDate(transaksiList[transaksiList.length - 1].created_at)} - ${formatDate(transaksiList[0].created_at)}` :
                    formatDate(currentDate);

                // Update print template content
                document.getElementById('print-period').textContent = dateRange;
                document.getElementById('print-date').textContent = formatDate(currentDate);
                document.getElementById('summary-total-transaksi').textContent = stats.totalTransaksi;
                document.getElementById('summary-total-pendapatan').textContent = formatCurrency(stats.totalPendapatan);
                document.getElementById('summary-rata-rata').textContent = formatCurrency(stats.rataRata);

                // Generate table content
                let tableContent = '';

                if (isDetailView && transaksiList.length === 1) {
                    // Single transaction detail view
                    const trx = transaksiList[0];
                    const siswaName = trx.siswa ? trx.siswa.nama : 'Siswa Dihapus';

                    tableContent = `
                        <div style="margin: 20px 0;">
                            <h2 style="color: #374151; font-size: 20px; margin-bottom: 15px;">Detail Transaksi #${trx.id}</h2>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <p><strong>ID Transaksi:</strong> #${trx.id}</p>
                                    <p><strong>Tanggal:</strong> ${formatDate(trx.created_at)}</p>
                                    <p><strong>Nama Siswa:</strong> ${siswaName}</p>
                                </div>
                                <div>
                                    <p><strong>Total Pembayaran:</strong> ${formatCurrency(trx.total)}</p>
                                    <p><strong>Status:</strong> <span style="color: green;">Selesai</span></p>
                                </div>
                            </div>
                        </div>

                        <h3 style="color: #374151; font-size: 16px; margin: 20px 0 10px 0;">Daftar Item yang Dibeli</h3>
                        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                            <thead>
                                <tr style="background-color: #f9fafb;">
                                    <th style="padding: 12px; text-align: left; border: 1px solid #d1d5db;">No</th>
                                    <th style="padding: 12px; text-align: left; border: 1px solid #d1d5db;">Nama Barang</th>
                                    <th style="padding: 12px; text-align: center; border: 1px solid #d1d5db;">Jumlah</th>
                                    <th style="padding: 12px; text-align: right; border: 1px solid #d1d5db;">Harga Satuan</th>
                                    <th style="padding: 12px; text-align: right; border: 1px solid #d1d5db;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>`;

                    if (trx.details && trx.details.length > 0) {
                        trx.details.forEach((detail, index) => {
                            const itemName = detail.barang ? detail.barang.nama_barang : 'Barang Dihapus';
                            const hargaSatuan = detail.barang ? detail.barang.harga : (detail.subtotal / detail.jumlah);

                            tableContent += `
                                <tr>
                                    <td style="padding: 8px; border: 1px solid #d1d5db;">${index + 1}</td>
                                    <td style="padding: 8px; border: 1px solid #d1d5db;">${itemName}</td>
                                    <td style="padding: 8px; text-align: center; border: 1px solid #d1d5db;">${detail.jumlah}</td>
                                    <td style="padding: 8px; text-align: right; border: 1px solid #d1d5db;">${formatCurrency(hargaSatuan)}</td>
                                    <td style="padding: 8px; text-align: right; border: 1px solid #d1d5db;">${formatCurrency(detail.subtotal)}</td>
                                </tr>`;
                        });
                    } else {
                        tableContent += `
                            <tr>
                                <td colspan="5" style="padding: 20px; text-align: center; border: 1px solid #d1d5db; color: #6b7280;">
                                    Tidak ada detail item untuk transaksi ini
                                </td>
                            </tr>`;
                    }

                    tableContent += `
                            </tbody>
                            <tfoot>
                                <tr style="background-color: #f3f4f6;">
                                    <td colspan="4" style="padding: 12px; text-align: right; border: 1px solid #d1d5db; font-weight: bold;">TOTAL:</td>
                                    <td style="padding: 12px; text-align: right; border: 1px solid #d1d5db; font-weight: bold; font-size: 16px;">${formatCurrency(trx.total)}</td>
                                </tr>
                            </tfoot>
                        </table>`;

                } else {
                    // Multiple transactions summary view
                    tableContent = `
                        <h2 style="color: #374151; font-size: 20px; margin: 20px 0 15px 0;">${title}</h2>
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #f9fafb;">
                                    <th style="padding: 12px; text-align: left; border: 1px solid #d1d5db;">No</th>
                                    <th style="padding: 12px; text-align: left; border: 1px solid #d1d5db;">ID Transaksi</th>
                                    <th style="padding: 12px; text-align: left; border: 1px solid #d1d5db;">Tanggal</th>
                                    <th style="padding: 12px; text-align: left; border: 1px solid #d1d5db;">Nama Siswa</th>
                                    <th style="padding: 12px; text-align: right; border: 1px solid #d1d5db;">Total</th>
                                </tr>
                            </thead>
                            <tbody>`;

                    if (transaksiList.length === 0) {
                        tableContent += `
                            <tr>
                                <td colspan="5" style="padding: 20px; text-align: center; border: 1px solid #d1d5db; color: #6b7280;">
                                    Tidak ada transaksi yang ditemukan
                                </td>
                            </tr>`;
                    } else {
                        transaksiList.forEach((trx, index) => {
                            const siswaName = trx.siswa ? trx.siswa.nama : 'Siswa Dihapus';
                            tableContent += `
                                <tr>
                                    <td style="padding: 8px; border: 1px solid #d1d5db;">${index + 1}</td>
                                    <td style="padding: 8px; border: 1px solid #d1d5db;">#${trx.id}</td>
                                    <td style="padding: 8px; border: 1px solid #d1d5db;">${formatDate(trx.created_at)}</td>
                                    <td style="padding: 8px; border: 1px solid #d1d5db;">${siswaName}</td>
                                    <td style="padding: 8px; text-align: right; border: 1px solid #d1d5db;">${formatCurrency(trx.total)}</td>
                                </tr>`;
                        });

                        // Add total row
                        tableContent += `
                            <tr style="background-color: #f3f4f6;">
                                <td colspan="4" style="padding: 12px; text-align: right; border: 1px solid #d1d5db; font-weight: bold;">TOTAL KESELURUHAN:</td>
                                <td style="padding: 12px; text-align: right; border: 1px solid #d1d5db; font-weight: bold; font-size: 16px;">${formatCurrency(stats.totalPendapatan)}</td>
                            </tr>`;
                    }

                    tableContent += `
                            </tbody>
                        </table>`;
                }

                document.getElementById('print-table-container').innerHTML = tableContent;
            }

            async function generatePDF(transaksiList, filename, title = 'Laporan Transaksi', isDetailView = false) {
                try {
                    showToast('Sedang membuat PDF...', 'success');

                    // Create print content
                    createPrintContent(transaksiList, title, isDetailView);

                    // Get print template
                    const printTemplate = document.getElementById('print-template');
                    const printContent = printTemplate.querySelector('.print-content');

                    // Show template temporarily for capture
                    printTemplate.style.display = 'block';
                    printTemplate.style.position = 'fixed';
                    printTemplate.style.left = '-9999px';
                    printTemplate.style.top = '0';
                    printTemplate.style.width = '210mm';
                    printTemplate.style.background = 'white';
                    printTemplate.style.padding = '20px';

                    // Use html2canvas to capture content
                    const canvas = await html2canvas(printContent, {
                        scale: 2,
                        useCORS: true,
                        allowTaint: true,
                        width: 794, // A4 width in pixels at 96 DPI
                        height: 1123, // A4 height in pixels at 96 DPI
                        backgroundColor: '#ffffff'
                    });

                    // Hide template
                    printTemplate.style.display = 'none';

                    // Create PDF
                    const { jsPDF } = window.jspdf;
                    const pdf = new jsPDF('p', 'mm', 'a4');

                    const imgData = canvas.toDataURL('image/png');
                    const imgWidth = 210; // A4 width in mm
                    const pageHeight = 295; // A4 height in mm
                    const imgHeight = (canvas.height * imgWidth) / canvas.width;
                    let heightLeft = imgHeight;
                    let position = 0;

                    // Add first page
                    pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;

                    // Add additional pages if needed
                    while (heightLeft >= 0) {
                        position = heightLeft - imgHeight;
                        pdf.addPage();
                        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                        heightLeft -= pageHeight;
                    }

                    // Save PDF
                    pdf.save(filename);
                    showToast('PDF berhasil dibuat dan diunduh!', 'success');

                } catch (error) {
                    console.error('Error generating PDF:', error);
                    showToast('Gagal membuat PDF. Silakan coba lagi.', 'error');
                }
            }

            function printTransaksi(transaksiList, title = 'Semua Transaksi', isDetailView = false) {
                try {
                    // Create print content
                    createPrintContent(transaksiList, title, isDetailView);

                    // Get the print content
                    const printContent = document.getElementById('print-template').innerHTML;

                    // Create new window for printing
                    const printWindow = window.open('', '_blank');
                    printWindow.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>Laporan Transaksi Kantin</title>
                            <style>
                                body {
                                    font-family: Arial, sans-serif;
                                    margin: 0;
                                    padding: 20px;
                                    font-size: 12px;
                                }
                                table {
                                    border-collapse: collapse;
                                    width: 100%;
                                    margin: 10px 0;
                                }
                                th, td {
                                    border: 1px solid #ddd;
                                    padding: 8px;
                                    text-align: left;
                                }
                                th {
                                    background-color: #f5f5f5;
                                    font-weight: bold;
                                }
                                .header {
                                    text-align: center;
                                    margin-bottom: 30px;
                                }
                                .company-info {
                                    margin-bottom: 20px;
                                }
                                .summary-stats {
                                    display: flex;
                                    justify-content: space-around;
                                    margin: 20px 0;
                                }
                                .summary-card {
                                    text-align: center;
                                    padding: 15px;
                                    border: 1px solid #ddd;
                                    border-radius: 8px;
                                    flex: 1;
                                    margin: 0 10px;
                                }
                                @page {
                                    margin: 1cm;
                                }
                                @media print {
                                    .no-print { display: none !important; }
                                }
                            </style>
                        </head>
                        <body>
                            ${printContent}
                        </body>
                        </html>
                    `);

                    printWindow.document.close();

                    // Wait for content to load then print
                    setTimeout(() => {
                        printWindow.focus();
                        printWindow.print();
                        printWindow.close();
                    }, 500);

                    showToast('Dokumen siap untuk dicetak!', 'success');

                } catch (error) {
                    console.error('Error printing:', error);
                    showToast('Gagal mencetak dokumen. Silakan coba lagi.', 'error');
                }
            }

            // --- 5. NAVIGASI TAMPILAN ---
            function switchView(viewToShow) {
                const isBarangView = viewToShow === 'barang';
                viewBarang.classList.toggle('hidden', !isBarangView);
                viewTransaksi.classList.toggle('hidden', isBarangView);

                const activeClasses = ['text-white', 'bg-gradient-to-r', 'from-blue-600', 'to-sky-600',
                    'shadow-lg'
                ];
                const inactiveClasses = ['text-gray-600', 'hover:bg-gray-100'];
                menuBarang.classList.remove(...(isBarangView ? inactiveClasses : activeClasses));
                menuBarang.classList.add(...(isBarangView ? activeClasses : inactiveClasses));
                menuTransaksi.classList.remove(...(!isBarangView ? inactiveClasses : activeClasses));
                menuTransaksi.classList.add(...(!isBarangView ? activeClasses : inactiveClasses));

                const pageTitleEl = document.getElementById('page-title');
                if (pageTitleEl) pageTitleEl.textContent = isBarangView ? 'Manajemen Barang' : 'Riwayat Penjualan';
            }

            // --- 6. LOGIKA MANAJEMEN BARANG ---
            async function loadBarang() {
                barangTableBody.innerHTML =
                    `<tr><td colspan="4" class="text-center p-8 text-gray-500">Memuat data barang...</td></tr>`;
                try {
                    const response = await fetch('/api/kantin/barang', {
                        headers
                    });
                    if (!response.ok) throw new Error('Gagal memuat data barang.');
                    barangDataCache = await response.json();
                    renderBarangTable(barangDataCache);
                    updateStats(barangDataCache);
                } catch (error) {
                    console.error(error);
                    barangTableBody.innerHTML =
                        `<tr><td colspan="4" class="text-center p-8 text-red-500">${error.message}</td></tr>`;
                }
            }

            function renderBarangTable(barangs) {
                barangTableBody.innerHTML = '';
                if (barangs.length === 0) {
                    barangTableBody.innerHTML =
                        `<tr><td colspan="4" class="text-center p-8 text-gray-500">Tidak ada barang yang ditemukan.</td></tr>`;
                    return;
                }
                barangs.forEach(barang => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50 border-b border-gray-200';
                    row.dataset.barangId = barang.id;
                    const imageUrl = barang.image ? `/storage/${barang.image}` :
                        'https://via.placeholder.com/150';
                    row.innerHTML =
                        `<td class="px-6 py-4 whitespace-nowrap"><div class="flex items-center"><div class="flex-shrink-0 h-10 w-10"><img class="h-10 w-10 rounded-full object-cover" src="${imageUrl}" alt=""></div><div class="ml-4"><div class="text-sm font-medium text-gray-900">${barang.nama_barang}</div></div></div></td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${formatCurrency(barang.harga)}</td><td class="px-6 py-4 whitespace-nowrap"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${barang.stok < 10 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'}">${barang.stok}</span></td><td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"><button class="edit-btn text-indigo-600 hover:text-indigo-900">Edit</button><button class="delete-btn text-red-600 hover:text-red-900 ml-4">Hapus</button></td>`;
                    barangTableBody.appendChild(row);
                });
            }

            function updateStats(barangs) {
                document.getElementById('total-barang').textContent = barangs.length;
                document.getElementById('stok-menipis').textContent = barangs.filter(b => b.stok < 10).length;
                document.getElementById('total-stok').textContent = barangs.reduce((sum, b) => sum + parseInt(b
                    .stok, 10), 0);
            }

            function openBarangModal(barang = null) {
                barangForm.reset();
                editingBarangId = barang ? barang.id : null;
                barangModalTitle.textContent = barang ? 'Edit Barang' : 'Tambah Barang Baru';
                if (barang) {
                    document.getElementById('nama_barang').value = barang.nama_barang;
                    document.getElementById('harga').value = barang.harga;
                    document.getElementById('stok').value = barang.stok;
                }
                barangModal.classList.remove('hidden');
            }

            async function handleFormSubmit(e) {
                e.preventDefault();
                barangModalSaveBtn.disabled = true;
                barangModalSaveBtn.textContent = 'Menyimpan...';

                const formData = new FormData(barangForm);
                let url = '/api/kantin/barang';

                const fetchHeaders = {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                };

                if (editingBarangId) {
                    url = `/api/kantin/barang/${editingBarangId}`;
                    formData.append('_method', 'PUT');
                }

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: fetchHeaders,
                        body: formData
                    });
                    const result = await response.json();
                    if (!response.ok) throw new Error(result.message || 'Gagal menyimpan data.');
                    showToast(`Barang berhasil ${editingBarangId ? 'diperbarui' : 'ditambahkan'}!`, 'success');
                    barangModal.classList.add('hidden');
                    await loadBarang();
                } catch (error) {
                    showToast(error.message, 'error');
                } finally {
                    barangModalSaveBtn.disabled = false;
                    barangModalSaveBtn.textContent = 'Simpan';
                }
            }

            async function deleteBarang(id) {
                const barang = barangDataCache.find(b => b.id == id);
                if (!barang) return;

                deleteItemNameEl.textContent = barang.nama_barang;
                deleteConfirmBtn.dataset.id = id;
                deleteConfirmModal.classList.remove('hidden');
            }

            async function handleConfirmDelete() {
                const id = deleteConfirmBtn.dataset.id;
                if (!id) return;

                deleteConfirmBtn.disabled = true;
                deleteConfirmBtn.textContent = 'Menghapus...';

                try {
                    const response = await fetch(`/api/kantin/barang/${id}`, {
                        method: 'DELETE',
                        headers
                    });
                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.message || 'Gagal menghapus barang.');
                    }
                    showToast('Barang berhasil dihapus.', 'success');
                    await loadBarang();
                } catch (error) {
                    showToast(error.message, 'error');
                } finally {
                    deleteConfirmBtn.disabled = false;
                    deleteConfirmBtn.textContent = 'Ya, Hapus Barang';
                    deleteConfirmModal.classList.add('hidden');
                }
            }

            // --- 7. LOGIKA RIWAYAT TRANSAKSI ---
            async function loadTransaksi() {
                transaksiTableBody.innerHTML =
                    `<tr><td colspan="5" class="text-center p-8 text-gray-500">Memuat riwayat transaksi...</td></tr>`;
                try {
                    const response = await fetch('/api/kantin/transaksi', {
                        headers
                    });
                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.message || `Gagal memuat data transaksi.`);
                    }
                    transaksiDataCache = await response.json();
                    renderTransaksiTable(transaksiDataCache);
                } catch (error) {
                    console.error(error);
                    transaksiTableBody.innerHTML =
                        `<tr><td colspan="5" class="text-center p-8 text-red-500">${error.message}</td></tr>`;
                }
            }

            function renderTransaksiTable(transaksiList) {
                transaksiTableBody.innerHTML = '';
                if (!transaksiList || transaksiList.length === 0) {
                    transaksiTableBody.innerHTML =
                        `<tr><td colspan="5" class="text-center p-8 text-gray-500">Tidak ada transaksi yang ditemukan.</td></tr>`;
                    return;
                }
                transaksiList.forEach(trx => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50 border-b border-gray-200';
                    row.dataset.transaksiId = trx.id;
                    const siswaName = trx.siswa ? trx.siswa.nama : 'Siswa Dihapus';
                    row.innerHTML =
                        `<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#${trx.id}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDate(trx.created_at)}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${siswaName}</td><td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">${formatCurrency(trx.total)}</td><td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium"><button class="detail-btn text-indigo-600 hover:text-indigo-900">Lihat Detail</button></td>`;
                    transaksiTableBody.appendChild(row);
                });
            }

            function openDetailModal(transaksi) {
                currentDetailTransaksi = transaksi; // Store for PDF export
                document.getElementById('detail-transaksi-id').textContent = transaksi.id;
                const itemList = document.getElementById('detail-item-list');
                itemList.innerHTML = '';
                if (transaksi.details && transaksi.details.length > 0) {
                    transaksi.details.forEach(item => {
                        const itemName = item.barang ? item.barang.nama_barang : 'Barang Dihapus';
                        const itemQuantity = item.jumlah;
                        const itemSubtotal = item.subtotal;
                        itemList.innerHTML +=
                            `<div class="flex justify-between items-center text-sm"><p class="text-gray-600">${itemQuantity} Pcs ${itemName}</p><p class="text-gray-800">${formatCurrency(itemSubtotal)}</p></div>`;
                    });
                } else {
                    itemList.innerHTML =
                        `<p class="text-sm text-gray-500">Tidak ada detail item untuk transaksi ini.</p>`;
                }
                document.getElementById('detail-total-harga').textContent = formatCurrency(transaksi.total);
                detailModal.classList.remove('hidden');
            }

            // --- 8. EVENT LISTENERS ---
            function setupEventListeners() {
                menuBarang.addEventListener('click', (e) => {
                    e.preventDefault();
                    switchView('barang');
                });
                menuTransaksi.addEventListener('click', (e) => {
                    e.preventDefault();
                    switchView('transaksi');
                });
                addBarangBtn.addEventListener('click', () => openBarangModal());
                barangModalCancelBtn.addEventListener('click', () => barangModal.classList.add('hidden'));
                barangForm.addEventListener('submit', handleFormSubmit);

                // PDF Export Event Listeners
                exportAllPdfBtn.addEventListener('click', async () => {
                    if (transaksiDataCache.length === 0) {
                        showToast('Tidak ada data transaksi untuk diekspor.', 'error');
                        return;
                    }
                    const currentDate = new Date().toISOString().split('T')[0];
                    await generatePDF(transaksiDataCache, `laporan-transaksi-${currentDate}.pdf`, 'Semua Transaksi');
                });

                printAllBtn.addEventListener('click', () => {
                    if (transaksiDataCache.length === 0) {
                        showToast('Tidak ada data transaksi untuk dicetak.', 'error');
                        return;
                    }
                    printTransaksi(transaksiDataCache, 'Semua Transaksi');
                });

                exportSinglePdfBtn.addEventListener('click', async () => {
                    if (!currentDetailTransaksi) {
                        showToast('Tidak ada data transaksi yang dipilih.', 'error');
                        return;
                    }
                    const filename = `detail-transaksi-${currentDetailTransaksi.id}.pdf`;
                    await generatePDF([currentDetailTransaksi], filename, `Detail Transaksi #${currentDetailTransaksi.id}`, true);
                });

                if (searchBarangForm) {
                    searchBarangForm.addEventListener('submit', (e) => {
                        e.preventDefault();
                        const keyword = searchBarangInput.value.toLowerCase();
                        const filteredBarang = barangDataCache.filter(b => b.nama_barang.toLowerCase()
                            .includes(keyword));
                        renderBarangTable(filteredBarang);
                    });
                    searchBarangForm.addEventListener('reset', () => renderBarangTable(barangDataCache));
                }

                if (searchTransaksiForm) {
                    searchTransaksiForm.addEventListener('submit', (e) => {
                        e.preventDefault();
                        const keyword = searchTransaksiInput.value.toLowerCase();
                        const filteredTransaksi = transaksiDataCache.filter(trx => {
                            const siswaName = trx.siswa ? trx.siswa.nama.toLowerCase() : '';
                            const transaksiId = trx.id.toString();
                            return siswaName.includes(keyword) || transaksiId.includes(keyword);
                        });
                        renderTransaksiTable(filteredTransaksi);
                    });
                    searchTransaksiForm.addEventListener('reset', () => renderTransaksiTable(transaksiDataCache));
                }

                document.getElementById('content').addEventListener('click', function(e) {
                    const target = e.target;
                    const barangRow = target.closest('tr[data-barang-id]');
                    if (barangRow) {
                        const barangId = barangRow.dataset.barangId;
                        const barang = barangDataCache.find(b => b.id == barangId);
                        if (target.classList.contains('edit-btn') && barang) openBarangModal(barang);
                        else if (target.classList.contains('delete-btn') && barang) deleteBarang(barang.id);
                    }

                    const transaksiRow = target.closest('tr[data-transaksi-id]');
                    if (transaksiRow && target.classList.contains('detail-btn')) {
                        const trxId = transaksiRow.dataset.transaksiId;
                        const trx = transaksiDataCache.find(t => t.id == trxId);
                        if (trx) openDetailModal(trx);
                    }
                });

                detailCloseBtn.addEventListener('click', () => detailModal.classList.add('hidden'));

                deleteCancelBtn.addEventListener('click', () => deleteConfirmModal.classList.add('hidden'));
                deleteConfirmBtn.addEventListener('click', handleConfirmDelete);

                const logoutBtnEl = document.getElementById('logout-btn');
                if (logoutBtnEl) logoutBtnEl.addEventListener('click', handleLogout);
            }

            // --- 9. INITIAL LOAD & SETUP INFO USER ---
            function initializeDashboard() {
                const userInitialEl = document.getElementById('user-initial');
                const userUsernameEl = document.getElementById('user-username');
                const userRoleEl = document.getElementById('user-role');

                if (userInitialEl) userInitialEl.textContent = user.username.charAt(0).toUpperCase();
                if (userUsernameEl) userUsernameEl.textContent = user.username;
                if (userRoleEl) userRoleEl.textContent = user.role.name;

                setupEventListeners();

                loadBarang();
                loadTransaksi();
            }

            initializeDashboard();
        });
    </script>
@endpush
