@extends('layouts.dashboardBank')

@section('title', 'Dashboard Bank')
@section('page-title', 'Dashboard') {{-- Judul default saat pertama kali dimuat --}}

@section('sidebar-menu')
    <a href="#" id="menu-dashboard" class="flex items-center px-4 py-3 text-gray-600 hover:bg-slate-100 rounded-lg">
        <i class="fa-solid fa-chart-pie w-5 h-5 mr-3 text-slate-500"></i>
        <span>Dashboard</span>
    </a>
    <a href="#" id="menu-topups" class="flex items-center px-4 py-3 mt-2 text-gray-600 hover:bg-slate-100 rounded-lg">
        <i class="fa-solid fa-arrow-up-right-dots w-5 h-5 mr-3 text-slate-500"></i>
        <span>Permintaan Top Up</span>
    </a>
    <a href="#" id="menu-withdrawals" class="flex items-center px-4 py-3 mt-2 text-gray-600 hover:bg-slate-100 rounded-lg">
        <i class="fas fa-money-bill-wave w-5 h-5 mr-3 text-slate-500"></i>
        <span>Permintaan Penarikan</span>
    </a>
@endsection

@section('content')
    {{-- Kontainer utama untuk semua view, diisi oleh JavaScript --}}
    <div id="view-container">
        <div class="text-center py-20">
            <p class="text-gray-500">Memuat data dashboard...</p>
        </div>
    </div>

    {{-- Toast Container --}}
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

    {{-- Modal Konfirmasi untuk Aksi Setujui/Tolak --}}
    <div id="process-request-modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-60 z-50 overflow-y-auto">
        <div class="relative top-20 mx-auto p-6 border-0 w-full max-w-md shadow-xl rounded-2xl bg-white">
            <div class="text-center">
                <div id="modal-icon-container" class="mx-auto flex items-center justify-center h-12 w-12 rounded-full">
                    <i id="modal-icon" class="fa-solid fa-question text-2xl"></i>
                </div>
                <h3 id="modal-title" class="text-lg leading-6 font-medium text-gray-900 mt-4">Konfirmasi Tindakan</h3>
                <div class="mt-2 px-2 py-3">
                    <p id="modal-message" class="text-sm text-gray-500">
                        Apakah Anda yakin ingin melanjutkan tindakan ini?
                    </p>
                </div>
                <div class="px-2 py-3 space-y-2">
                    <button id="modal-confirm-action-btn" data-type="" data-id="" data-status=""
                            class="px-4 py-2.5 text-white text-base font-semibold rounded-lg w-full shadow-sm focus:outline-none focus:ring-2 transition-colors">
                        Ya, Lanjutkan
                    </button>
                    <button id="modal-cancel-action-btn"
                            class="px-4 py-2.5 bg-slate-100 text-slate-800 text-base font-medium rounded-lg w-full shadow-sm hover:bg-slate-200 focus:outline-none transition-colors">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail Siswa --}}
    <div id="student-detail-modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-60 z-50 overflow-y-auto">
        <div class="relative top-4 mx-auto p-6 border-0 w-full max-w-4xl shadow-xl rounded-2xl bg-white my-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Detail Aktivitas Siswa</h3>
                <div class="flex gap-2">
                    <button id="print-student-detail-btn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                        <i class="fa-solid fa-print mr-2"></i>Print
                    </button>
                    <button id="export-student-detail-btn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                        <i class="fa-solid fa-download mr-2"></i>Export PDF
                    </button>
                    <button id="close-student-detail-btn" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 focus:outline-none">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
            <div id="student-detail-content" class="space-y-4">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<!-- jsPDF Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- jsPDF AutoTable Plugin -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. OTENTIKASI & INISIALISASI ---
        const token = localStorage.getItem('auth_token');
        const user = JSON.parse(localStorage.getItem('user'));
        if (!token || !user || !user.role || !['bank', 'admin'].includes(user.role.name)) {
            localStorage.clear();
            window.location.href = '{{ route("login") }}';
            return;
        }
        const headers = { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json', 'Content-Type': 'application/json' };
        let topupDataCache = [], withdrawalDataCache = [], currentView = null, financialChart = null;

        // --- 2. DOM ELEMENTS (Statis - Yang Selalu Ada) ---
        const pageTitle = document.getElementById('page-title');
        const viewContainer = document.getElementById('view-container');
        const menus = { dashboard: document.getElementById('menu-dashboard'), topups: document.getElementById('menu-topups'), withdrawals: document.getElementById('menu-withdrawals') };
        const processRequestModal = document.getElementById('process-request-modal');
        const confirmActionButton = document.getElementById('modal-confirm-action-btn');
        const cancelActionButton = document.getElementById('modal-cancel-action-btn');
        const modalMessage = document.getElementById('modal-message');
        const modalTitle = document.getElementById('modal-title');
        const modalIconContainer = document.getElementById('modal-icon-container');
        const modalIcon = document.getElementById('modal-icon');
        const userInitialEl = document.getElementById('user-initial');
        const userUsernameEl = document.getElementById('user-username');
        const logoutBtnEl = document.getElementById('logout-btn');

        // Student Detail Modal Elements
        const studentDetailModal = document.getElementById('student-detail-modal');
        const studentDetailContent = document.getElementById('student-detail-content');
        const closeStudentDetailBtn = document.getElementById('close-student-detail-btn');
        const printStudentDetailBtn = document.getElementById('print-student-detail-btn');
        const exportStudentDetailBtn = document.getElementById('export-student-detail-btn');

        // --- 3. HELPER & RENDER FUNCTIONS ---
        const formatCurrency = (n) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);
        const formatDate = (d) => new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        const formatDateOnly = (d) => new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            const icon = type === 'success' ? `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>` : `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
            toast.className = `flex items-center px-4 py-3 rounded-lg text-white shadow-lg transform transition-all duration-300 opacity-0 -translate-y-2 ${bgColor}`;
            toast.innerHTML = `${icon}<span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => toast.classList.remove('opacity-0', '-translate-y-2'), 50);
            setTimeout(() => { toast.classList.add('opacity-0', 'translate-y-2'); setTimeout(() => toast.remove(), 300); }, 4000);
        }

        function getDashboardViewHTML() {
            return `
            <div>
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-semibold text-slate-800">Ringkasan Keuangan</h2>
                            <p class="text-gray-500">Analisis aktivitas keuangan di platform Kantin Fintech.</p>
                        </div>
                        <div class="flex gap-3">
                            <button id="export-summary-btn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                                <i class="fa-solid fa-download mr-2"></i>Export Ringkasan
                            </button>
                            <button id="print-summary-btn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                <i class="fa-solid fa-print mr-2"></i>Print Ringkasan
                            </button>
                        </div>
                    </div>
                </div>
                <!-- KPI Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Total Top Up -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <div class="flex items-center"><div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100"><i class="fa-solid fa-wallet text-xl text-green-600"></i></div><div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Total Top Up Disetujui</h3><p id="total-topup" class="text-2xl font-bold text-slate-900 mt-1">Memuat...</p></div></div>
                    </div>
                    <!-- Total Penarikan -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <div class="flex items-center"><div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-200"><i class="fa-solid fa-money-bill-transfer text-xl text-red-600"></i></div><div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Total Penarikan Disetujui</h3><p id="total-withdrawal" class="text-2xl font-bold text-slate-900 mt-1">Memuat...</p></div></div>
                    </div>
                    <!-- Permintaan Menunggu -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <div class="flex items-center"><div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-amber-100"><i class="fa-solid fa-hourglass-half text-xl text-amber-600"></i></div><div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Permintaan Menunggu</h3><p id="total-pending" class="text-2xl font-bold text-slate-900 mt-1">Memuat...</p></div></div>
                    </div>
                </div>

                <!-- Diagram & Aktivitas Terbaru -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Aktivitas Terbaru (Diproses)</h3>
                        <div id="recent-activity-container" class="space-y-4">
                            <p class="text-center text-gray-500 py-8">Memuat aktivitas...</p>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        function getRequestTableViewHTML(title, tableId, searchPlaceholder) {
            const requestType = tableId.includes('topup') ? 'topup' : 'withdrawal';
            return `
            <div>
                <div class="mb-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-semibold text-slate-800">${title}</h2>
                            <p class="text-gray-500">Daftar permintaan yang perlu Anda proses.</p>
                        </div>
                        <div class="flex gap-3">
                            <button id="export-all-${requestType}-btn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                                <i class="fa-solid fa-download mr-2"></i>Export Semua
                            </button>
                            <button id="print-all-${requestType}-btn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                <i class="fa-solid fa-print mr-2"></i>Print Semua
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mb-6 bg-white rounded-xl shadow-sm border border-slate-100 p-4 flex flex-col sm:flex-row items-center gap-4">
                    <form id="search-form" class="flex-grow w-full flex">
                        <div class="relative flex-grow">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-search text-gray-400"></i>
                            </div>
                            <input type="text" id="search-input" placeholder="${searchPlaceholder}" class="w-full pl-11 pr-4 py-3 border border-slate-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white sm:text-sm">
                        </div>
                        <button type="button" id="reset-filter-btn" class="ml-2 px-4 py-3 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 focus:outline-none">Reset</button>
                    </form>
                    <div class="w-full sm:w-auto flex-shrink-0">
                        <select id="filter-status" class="w-full p-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <option value="all">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-100">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="${tableId}" class="divide-y divide-slate-200"></tbody>
                        </table>
                    </div>
                </div>
            </div>`;
        }

        function renderRecentActivities(activities) {
            const container = document.getElementById('recent-activity-container');
            if (!container) return;
            container.innerHTML = '';
            if (!activities || activities.length === 0) {
                container.innerHTML = `<p class="text-center text-gray-500 py-8">Belum ada aktivitas yang diproses.</p>`;
                return;
            }
            activities.forEach(item => {
                const isTopup = item.type === 'topup';
                const isCompleted = item.status === 'completed';
                const icon = isTopup ? 'fa-wallet' : 'fa-money-bill-transfer';
                const color = isTopup ? 'text-green-600' : 'text-red-600';
                const amountSign = isTopup ? '+' : '-';

                const siswaName = item.siswa ? item.siswa.nama : '<i class="text-gray-500">Siswa Dihapus</i>';

                const itemHtml = `
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center ${isTopup ? 'bg-green-100' : 'bg-red-100'}">
                            <i class="fa-solid ${icon} ${color}"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-semibold text-slate-800">
                                ${isTopup ? 'Top Up' : 'Penarikan'} oleh ${siswaName}
                            </p>
                            <p class="text-xs ${isCompleted ? 'text-green-600' : 'text-red-600'}">${isCompleted ? 'Disetujui' : 'Ditolak'}</p>
                        </div>
                    </div>
                    <p class="text-sm font-bold ${color}">${amountSign} ${formatCurrency(item.jumlah)}</p>
                </div>`;
                container.innerHTML += itemHtml;
            });
        }

        function renderRequestTable(data, tableId) {
            const tableBody = document.getElementById(tableId);
            if (!tableBody) return;
            tableBody.innerHTML = '';
            if (!Array.isArray(data) || data.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="6" class="text-center p-8 text-gray-500">Tidak ada data yang cocok.</td></tr>`;
                return;
            }
            data.forEach(item => {
                let statusClass, statusText;
                switch (item.status) {
                    case 'pending': statusClass = 'bg-amber-100 text-amber-800'; statusText = 'Pending'; break;
                    case 'completed': statusClass = 'bg-green-100 text-green-800'; statusText = 'Completed'; break;
                    case 'rejected': statusClass = 'bg-red-100 text-red-800'; statusText = 'Rejected'; break;
                    default: statusClass = 'bg-gray-100 text-gray-800'; statusText = 'Unknown';
                }

                const siswaName = item.siswa ? item.siswa.nama : '<i class="text-gray-500">Data Siswa Tidak Tersedia</i>';

                const actionButtons = item.status === 'pending' ?
                    `<button data-id="${item.id}" class="approve-btn text-green-600 hover:text-green-800 font-semibold mr-3">Setujui</button>
                     <button data-id="${item.id}" class="reject-btn text-red-600 hover:text-red-800 font-semibold mr-3">Tolak</button>
                     <button data-student-id="${item.siswa_id}" class="detail-btn text-blue-600 hover:text-blue-800 font-semibold">Detail</button>` :
                    `<span class="text-xs text-gray-500 mr-3">Diproses oleh ${item.user ? item.user.username : '-'}</span>
                     <button data-student-id="${item.siswa_id}" class="detail-btn text-green-600 hover:text-blue-800 font-semibold">Detail</button>`;

                const row = document.createElement('tr');
                row.className = 'hover:bg-slate-50';
                row.innerHTML = `
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#${item.id}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">${formatDate(item.created_at)}</td>
                    <td class="px-6 py-4 text-sm text-gray-800">${siswaName}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-slate-900">${formatCurrency(item.jumlah)}</td>
                    <td class="px-6 py-4 text-center text-sm">
                        <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">${statusText}</span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm">${actionButtons}</td>`;
                tableBody.appendChild(row);
            });
        }

        // --- 4. PDF & PRINT FUNCTIONS ---
        async function generateSummaryPDF(print = false) {
            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();

                // Header
                doc.setFontSize(20);
                doc.text('LAPORAN RINGKASAN KEUANGAN', 105, 20, { align: 'center' });
                doc.setFontSize(12);
                doc.text('Kantin Fintech - Dashboard Bank', 105, 30, { align: 'center' });
                doc.text(`Tanggal: ${formatDateOnly(new Date())}`, 105, 40, { align: 'center' });

                // Get current stats
                const totalTopupEl = document.getElementById('total-topup');
                const totalWithdrawalEl = document.getElementById('total-withdrawal');
                const totalPendingEl = document.getElementById('total-pending');

                const totalTopup = totalTopupEl ? totalTopupEl.textContent : 'N/A';
                const totalWithdrawal = totalWithdrawalEl ? totalWithdrawalEl.textContent : 'N/A';
                const totalPending = totalPendingEl ? totalPendingEl.textContent : 'N/A';

                // Summary table
                doc.autoTable({
                    head: [['Kategori', 'Nilai']],
                    body: [
                        ['Total Top Up Disetujui', totalTopup],
                        ['Total Penarikan Disetujui', totalWithdrawal],
                        ['Permintaan Menunggu', totalPending]
                    ],
                    startY: 50,
                    theme: 'grid',
                    headStyles: { fillColor: [59, 130, 246] },
                    styles: { cellPadding: 5, fontSize: 11 }
                });

                // Recent Activities
                const recentContainer = document.getElementById('recent-activity-container');
                if (recentContainer && !recentContainer.textContent.includes('Belum ada aktivitas')) {
                    doc.setFontSize(14);
                    doc.text('Aktivitas Terbaru (Diproses)', 20, doc.lastAutoTable.finalY + 20);

                    // Get recent activities data (you might need to modify this based on your data structure)
                    // For now, I'll create a placeholder
                    doc.autoTable({
                        head: [['Tanggal', 'Jenis', 'Siswa', 'Jumlah', 'Status']],
                        body: [
                            // This should be populated with actual recent activities data
                            ['Sample data - implement based on your data structure']
                        ],
                        startY: doc.lastAutoTable.finalY + 25,
                        theme: 'striped',
                        headStyles: { fillColor: [59, 130, 246] },
                        styles: { cellPadding: 3, fontSize: 10 }
                    });
                }

                if (print) {
                    doc.autoPrint();
                    window.open(doc.output('bloburl'), '_blank');
                } else {
                    doc.save(`Ringkasan-Keuangan-${formatDateOnly(new Date()).replace(/\s/g, '-')}.pdf`);
                }

                showToast(print ? 'Dokumen siap untuk dicetak' : 'PDF berhasil diunduh', 'success');
            } catch (error) {
                console.error('Error generating PDF:', error);
                showToast('Gagal menghasilkan PDF', 'error');
            }
        }

        async function generateRequestsPDF(type, print = false) {
            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();

                const dataCache = type === 'topup' ? topupDataCache : withdrawalDataCache;
                const title = type === 'topup' ? 'TOP UP' : 'PENARIKAN';

                // Header
                doc.setFontSize(18);
                doc.text(`LAPORAN PERMINTAAN ${title}`, 105, 20, { align: 'center' });
                doc.setFontSize(12);
                doc.text('Kantin Fintech - Dashboard Bank', 105, 30, { align: 'center' });
                doc.text(`Tanggal: ${formatDateOnly(new Date())}`, 105, 40, { align: 'center' });
                doc.text(`Total Data: ${dataCache.length} permintaan`, 105, 50, { align: 'center' });

                // Prepare table data
                const tableData = dataCache.map(item => [
                    `#${item.id}`,
                    formatDateOnly(item.created_at),
                    item.siswa ? item.siswa.nama : 'N/A',
                    formatCurrency(item.jumlah),
                    item.status.toUpperCase(),
                    item.user ? item.user.username : '-'
                ]);

                // Generate table
                doc.autoTable({
                    head: [['ID', 'Tanggal', 'Siswa', 'Jumlah', 'Status', 'Diproses Oleh']],
                    body: tableData,
                    startY: 60,
                    theme: 'striped',
                    headStyles: {
                        fillColor: type === 'topup' ? [34, 197, 94] : [239, 68, 68],
                        textColor: [255, 255, 255]
                    },
                    styles: {
                        cellPadding: 3,
                        fontSize: 9,
                        overflow: 'linebreak'
                    },
                    columnStyles: {
                        0: { cellWidth: 15 },
                        1: { cellWidth: 25 },
                        2: { cellWidth: 40 },
                        3: { cellWidth: 30 },
                        4: { cellWidth: 25 },
                        5: { cellWidth: 25 }
                    }
                });

                // Summary statistics at the bottom
                const pendingCount = dataCache.filter(item => item.status === 'pending').length;
                const completedCount = dataCache.filter(item => item.status === 'completed').length;
                const rejectedCount = dataCache.filter(item => item.status === 'rejected').length;
                const totalAmount = dataCache
                    .filter(item => item.status === 'completed')
                    .reduce((sum, item) => sum + item.jumlah, 0);

                doc.autoTable({
                    head: [['Statistik', 'Nilai']],
                    body: [
                        ['Total Pending', pendingCount.toString()],
                        ['Total Completed', completedCount.toString()],
                        ['Total Rejected', rejectedCount.toString()],
                        ['Total Nilai Disetujui', formatCurrency(totalAmount)]
                    ],
                    startY: doc.lastAutoTable.finalY + 10,
                    theme: 'grid',
                    headStyles: { fillColor: [75, 85, 99] },
                    styles: { cellPadding: 4, fontSize: 10 }
                });

                if (print) {
                    doc.autoPrint();
                    window.open(doc.output('bloburl'), '_blank');
                } else {
                    doc.save(`Laporan-${title}-${formatDateOnly(new Date()).replace(/\s/g, '-')}.pdf`);
                }

                showToast(print ? 'Dokumen siap untuk dicetak' : 'PDF berhasil diunduh', 'success');
            } catch (error) {
                console.error('Error generating PDF:', error);
                showToast('Gagal menghasilkan PDF', 'error');
            }
        }

        async function loadStudentDetail(studentId) {
            try {
                const response = await fetch(`/api/bank/student/${studentId}/detail`, { headers });
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                const data = await response.json();
                return data;
            } catch (error) {
                console.error('Error loading student detail:', error);
                showToast('Gagal memuat detail siswa', 'error');
                return null;
            }
        }

        async function showStudentDetail(studentId) {
            const data = await loadStudentDetail(studentId);
            if (!data) return;

            const { student, topups, withdrawals, transactions } = data;

            // Store current student data for PDF generation
            window.currentStudentData = data;

            const content = `
                <div class="space-y-6">
                    <!-- Student Info -->
                    <div class="bg-slate-50 rounded-lg p-6">
                        <h4 class="text-lg font-semibold text-slate-800 mb-4">Informasi Siswa</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Nama Lengkap</p>
                                <p class="font-semibold text-slate-800">${student.nama}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">NISN</p>
                                <p class="font-semibold text-slate-800">${student.nisn || 'N/A'}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Kelas</p>
                                <p class="font-semibold text-slate-800">${student.kelas || 'N/A'}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Saldo Saat Ini</p>
                                <p class="font-semibold text-green-600">${formatCurrency(student.saldo || 0)}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-green-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fa-solid fa-arrow-up text-green-600 text-xl mr-3"></i>
                                <div>
                                    <p class="text-sm text-green-700">Total Top Up</p>
                                    <p class="text-lg font-bold text-green-800">${formatCurrency(
                                        topups.filter(t => t.status === 'completed').reduce((sum, t) => sum + t.jumlah, 0)
                                    )}</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-red-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fa-solid fa-arrow-down text-red-600 text-xl mr-3"></i>
                                <div>
                                    <p class="text-sm text-red-700">Total Penarikan</p>
                                    <p class="text-lg font-bold text-red-800">${formatCurrency(
                                        withdrawals.filter(w => w.status === 'completed').reduce((sum, w) => sum + w.jumlah, 0)
                                    )}</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-blue-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fa-solid fa-shopping-cart text-blue-600 text-xl mr-3"></i>
                                <div>
                                    <p class="text-sm text-blue-700">Total Transaksi</p>
                                    <p class="text-lg font-bold text-blue-800">${transactions.length}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    <div class="bg-white rounded-lg border border-slate-200">
                        <div class="px-6 py-4 border-b border-slate-200">
                            <h4 class="text-lg font-semibold text-slate-800">Riwayat Transaksi Terbaru</h4>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    ${transactions.slice(0, 10).map(transaction => `
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-6 py-4 text-sm text-gray-500">${formatDate(transaction.created_at)}</td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                                    transaction.type === 'topup' ? 'bg-green-100 text-green-800' :
                                                    transaction.type === 'withdrawal' ? 'bg-red-100 text-red-800' :
                                                    'bg-blue-100 text-blue-800'
                                                }">
                                                    ${transaction.type === 'topup' ? 'Top Up' :
                                                      transaction.type === 'withdrawal' ? 'Penarikan' : 'Transaksi'}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-800">${transaction.keterangan || '-'}</td>
                                            <td class="px-6 py-4 text-sm font-semibold text-right ${
                                                transaction.type === 'topup' ? 'text-green-600' : 'text-red-600'
                                            }">
                                                ${transaction.type === 'topup' ? '+' : '-'}${formatCurrency(transaction.jumlah)}
                                            </td>
                                            <td class="px-6 py-4 text-center text-sm">
                                                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full ${
                                                    transaction.status === 'completed' ? 'bg-green-100 text-green-800' :
                                                    transaction.status === 'pending' ? 'bg-amber-100 text-amber-800' :
                                                    'bg-red-100 text-red-800'
                                                }">
                                                    ${transaction.status.charAt(0).toUpperCase() + transaction.status.slice(1)}
                                                </span>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                        ${transactions.length > 10 ?
                            `<div class="px-6 py-3 bg-slate-50 text-center text-sm text-gray-500">
                                Menampilkan 10 dari ${transactions.length} transaksi
                            </div>` : ''
                        }
                    </div>
                </div>
            `;

            studentDetailContent.innerHTML = content;
            studentDetailModal.classList.remove('hidden');
        }

        async function generateStudentDetailPDF(print = false) {
            if (!window.currentStudentData) {
                showToast('Data siswa tidak tersedia', 'error');
                return;
            }

            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                const { student, topups, withdrawals, transactions } = window.currentStudentData;

                // Header
                doc.setFontSize(18);
                doc.text('DETAIL AKTIVITAS SISWA', 105, 20, { align: 'center' });
                doc.setFontSize(12);
                doc.text('Kantin Fintech - Dashboard Bank', 105, 30, { align: 'center' });
                doc.text(`Tanggal: ${formatDateOnly(new Date())}`, 105, 40, { align: 'center' });

                // Student Info
                doc.setFontSize(14);
                doc.text('Informasi Siswa', 20, 55);
                doc.autoTable({
                    body: [
                        ['Nama Lengkap', student.nama],
                        ['NISN', student.nisn || 'N/A'],
                        ['Kelas', student.kelas || 'N/A'],
                        ['Saldo Saat Ini', formatCurrency(student.saldo || 0)]
                    ],
                    startY: 60,
                    theme: 'plain',
                    styles: { cellPadding: 3, fontSize: 11 },
                    columnStyles: { 0: { fontStyle: 'bold', cellWidth: 40 } }
                });

                // Statistics
                const totalTopup = topups.filter(t => t.status === 'completed').reduce((sum, t) => sum + t.jumlah, 0);
                const totalWithdrawal = withdrawals.filter(w => w.status === 'completed').reduce((sum, w) => sum + w.jumlah, 0);

                doc.setFontSize(14);
                doc.text('Statistik Keuangan', 20, doc.lastAutoTable.finalY + 15);
                doc.autoTable({
                    head: [['Kategori', 'Jumlah', 'Total Nilai']],
                    body: [
                        ['Top Up Disetujui', topups.filter(t => t.status === 'completed').length.toString(), formatCurrency(totalTopup)],
                        ['Penarikan Disetujui', withdrawals.filter(w => w.status === 'completed').length.toString(), formatCurrency(totalWithdrawal)],
                        ['Total Transaksi', transactions.length.toString(), '-']
                    ],
                    startY: doc.lastAutoTable.finalY + 20,
                    theme: 'grid',
                    headStyles: { fillColor: [59, 130, 246] },
                    styles: { cellPadding: 4, fontSize: 10 }
                });

                // Recent Transactions
                if (transactions.length > 0) {
                    doc.setFontSize(14);
                    doc.text('Riwayat Transaksi (10 Terbaru)', 20, doc.lastAutoTable.finalY + 15);

                    const transactionData = transactions.slice(0, 10).map(transaction => [
                        formatDateOnly(transaction.created_at),
                        transaction.type === 'topup' ? 'Top Up' :
                        transaction.type === 'withdrawal' ? 'Penarikan' : 'Transaksi',
                        transaction.keterangan || '-',
                        `${transaction.type === 'topup' ? '+' : '-'}${formatCurrency(transaction.jumlah)}`,
                        transaction.status.charAt(0).toUpperCase() + transaction.status.slice(1)
                    ]);

                    doc.autoTable({
                        head: [['Tanggal', 'Jenis', 'Keterangan', 'Jumlah', 'Status']],
                        body: transactionData,
                        startY: doc.lastAutoTable.finalY + 20,
                        theme: 'striped',
                        headStyles: { fillColor: [75, 85, 99] },
                        styles: {
                            cellPadding: 3,
                            fontSize: 8,
                            overflow: 'linebreak'
                        },
                        columnStyles: {
                            0: { cellWidth: 25 },
                            1: { cellWidth: 20 },
                            2: { cellWidth: 35 },
                            3: { cellWidth: 30 },
                            4: { cellWidth: 20 }
                        }
                    });
                }

                if (print) {
                    doc.autoPrint();
                    window.open(doc.output('bloburl'), '_blank');
                } else {
                    doc.save(`Detail-Siswa-${student.nama.replace(/\s/g, '-')}-${formatDateOnly(new Date()).replace(/\s/g, '-')}.pdf`);
                }

                showToast(print ? 'Dokumen siap untuk dicetak' : 'PDF berhasil diunduh', 'success');
            } catch (error) {
                console.error('Error generating student detail PDF:', error);
                showToast('Gagal menghasilkan PDF', 'error');
            }
        }

        // --- 5. LOGIKA APLIKASI ---
        function switchView(viewToShow) {
            if (currentView === viewToShow) return;
            currentView = viewToShow;
            Object.keys(menus).forEach(key => {
                const menu = menus[key];
                if (!menu) return;
                const isActive = key === viewToShow;
                const activeClasses = ['text-white', 'bg-gradient-to-r', 'from-sky-500', 'to-blue-600', 'shadow-lg'];
                const inactiveClasses = ['text-gray-600', 'hover:bg-slate-100'];
                menu.classList.remove(...(isActive ? inactiveClasses : activeClasses));
                menu.classList.add(...(isActive ? activeClasses : inactiveClasses));
            });
            const titleMap = { dashboard: 'Dashboard', topups: 'Permintaan Top Up', withdrawals: 'Permintaan Penarikan' };
            if (pageTitle) pageTitle.textContent = titleMap[viewToShow] || 'Dashboard';

            if (viewToShow === 'dashboard') {
                viewContainer.innerHTML = getDashboardViewHTML();
                loadDashboardStats();
            }
            else if (viewToShow === 'topups') {
                viewContainer.innerHTML = getRequestTableViewHTML('Proses Permintaan Top Up', 'topup-table-body', 'Cari ID atau nama siswa...');
                renderRequestTable(topupDataCache, 'topup-table-body');
                setupDynamicEventListeners();
            } else if (viewToShow === 'withdrawals') {
                viewContainer.innerHTML = getRequestTableViewHTML('Proses Permintaan Penarikan', 'withdrawal-table-body', 'Cari ID atau nama siswa...');
                renderRequestTable(withdrawalDataCache, 'withdrawal-table-body');
                setupDynamicEventListeners();
            }
        }

        async function init() {
            setupStaticEventListeners();
            await Promise.all([loadTopups(), loadWithdrawals()]);
            switchView('dashboard');
        }

        async function loadDashboardStats() {
            try {
                const response = await fetch('/api/bank/laporan', { headers });
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                const data = await response.json();

                const totalTopupEl = document.getElementById('total-topup');
                const totalWithdrawalEl = document.getElementById('total-withdrawal');
                const totalPendingEl = document.getElementById('total-pending');

                if (totalTopupEl) totalTopupEl.textContent = formatCurrency(data.total_topup || 0);
                if (totalWithdrawalEl) totalWithdrawalEl.textContent = formatCurrency(data.total_withdrawal || 0);
                if (totalPendingEl) totalPendingEl.textContent = data.total_pending || 0;

                renderRecentActivities(data.recent_processed || []);

            } catch (error) {
                console.error('Gagal memuat laporan:', error);
                showToast('Gagal memuat data ringkasan.', 'error');
            }
        }

        async function loadTopups() {
            try {
                const response = await fetch('/api/bank/topups', { headers });
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                topupDataCache = await response.json();
                if (currentView === 'topups') {
                    renderRequestTable(topupDataCache, 'topup-table-body');
                    resetFilters();
                }
            } catch (e) {
                console.error('Error loading topups:', e);
                showToast('Gagal memuat data topup.', 'error');
            }
        }

        async function loadWithdrawals() {
            try {
                const response = await fetch('/api/bank/withdrawals', { headers });
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                withdrawalDataCache = await response.json();
                if (currentView === 'withdrawals') {
                    renderRequestTable(withdrawalDataCache, 'withdrawal-table-body');
                    resetFilters();
                }
            } catch (e) {
                console.error('Error loading withdrawals:', e);
                showToast('Gagal memuat data penarikan.', 'error');
            }
        }

        function openConfirmationModal(type, id, status) {
            if (!modalTitle || !processRequestModal) return;
            let actionText, buttonClass, buttonText, iconContainerClass, iconClass, titleText;
            const requestTypeText = type === 'topups' ? 'Top Up' : 'Penarikan';
            if (status === 'completed') {
                titleText = `Setujui Permintaan`;
                actionText = 'MENYETUJUI';
                buttonText = 'Ya, Setujui';
                buttonClass = 'bg-green-600 hover:bg-green-700 focus:ring-green-500';
                iconContainerClass = 'bg-green-100';
                iconClass = 'fa-solid fa-check text-2xl text-green-600';
            } else {
                titleText = `Tolak Permintaan`;
                actionText = 'MENOLAK';
                buttonText = 'Ya, Tolak';
                buttonClass = 'bg-red-600 hover:bg-red-700 focus:ring-red-500';
                iconContainerClass = 'bg-red-100';
                iconClass = 'fa-solid fa-times text-2xl text-red-600';
            }
            modalTitle.textContent = titleText;
            modalMessage.innerHTML = `Apakah Anda yakin ingin <strong>${actionText}</strong> permintaan ${requestTypeText} dengan ID <strong>#${id}</strong>?`;
            modalIconContainer.className = `mx-auto flex items-center justify-center h-12 w-12 rounded-full ${iconContainerClass}`;
            modalIcon.className = iconClass;
            confirmActionButton.textContent = buttonText;
            confirmActionButton.className = `px-4 py-2.5 text-white text-base font-semibold rounded-lg w-full shadow-sm focus:outline-none focus:ring-2 transition-colors ${buttonClass}`;
            confirmActionButton.dataset.type = type;
            confirmActionButton.dataset.id = id;
            confirmActionButton.dataset.status = status;
            processRequestModal.classList.remove('hidden');
        }

        async function handleConfirmAction() {
            const { type, id, status } = confirmActionButton.dataset;
            if (!type || !id || !status) return;

            const originalText = confirmActionButton.textContent;
            confirmActionButton.disabled = true;
            confirmActionButton.textContent = 'Memproses...';

            try {
                const url = `/api/bank/${type}/${id}`;
                const response = await fetch(url, {
                    method: 'PUT',
                    headers,
                    body: JSON.stringify({ status })
                });

                if (!response.ok) {
                    const result = await response.json();
                    throw new Error(result.message || 'Gagal memproses permintaan.');
                }

                const statusText = status === 'completed' ? 'disetujui' : 'ditolak';
                showToast(`Permintaan berhasil ${statusText}.`, 'success');

                await Promise.all([loadTopups(), loadWithdrawals()]);

                if (currentView === 'dashboard') {
                    loadDashboardStats();
                }

            } catch (error) {
                console.error('Error processing request:', error);
                showToast(error.message, 'error');
            } finally {
                confirmActionButton.disabled = false;
                confirmActionButton.textContent = originalText;
                processRequestModal.classList.add('hidden');
            }
        }

        async function handleLogout() {
            try {
                await fetch('/api/logout', { method: 'POST', headers });
            }
            catch (error) {
                console.error("Logout API call failed, proceeding.", error);
            }
            finally {
                localStorage.clear();
                window.location.href = '{{ route("login") }}';
            }
        }

        // --- 6. EVENT LISTENERS ---
        function setupDynamicEventListeners() {
            const form = document.getElementById('search-form');
            const input = document.getElementById('search-input');
            const filter = document.getElementById('filter-status');
            const resetButton = document.getElementById('reset-filter-btn');

            // Export/Print buttons
            const exportAllTopupBtn = document.getElementById('export-all-topup-btn');
            const printAllTopupBtn = document.getElementById('print-all-topup-btn');
            const exportAllWithdrawalBtn = document.getElementById('export-all-withdrawal-btn');
            const printAllWithdrawalBtn = document.getElementById('print-all-withdrawal-btn');

            if (form) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    applyFilters();
                });
            }

            if (resetButton) {
                resetButton.addEventListener('click', (e) => {
                    e.preventDefault();
                    resetFilters();
                });
            }

            if (filter) {
                filter.addEventListener('change', applyFilters);
            }

            if (input) {
                input.addEventListener('input', debounce(applyFilters, 300));
            }

            // Export/Print event listeners
            if (exportAllTopupBtn) {
                exportAllTopupBtn.addEventListener('click', () => generateRequestsPDF('topup', false));
            }
            if (printAllTopupBtn) {
                printAllTopupBtn.addEventListener('click', () => generateRequestsPDF('topup', true));
            }
            if (exportAllWithdrawalBtn) {
                exportAllWithdrawalBtn.addEventListener('click', () => generateRequestsPDF('withdrawal', false));
            }
            if (printAllWithdrawalBtn) {
                printAllWithdrawalBtn.addEventListener('click', () => generateRequestsPDF('withdrawal', true));
            }
        }

        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        function resetFilters() {
            const input = document.getElementById('search-input');
            const filter = document.getElementById('filter-status');

            if (input) input.value = '';
            if (filter) filter.value = 'all';

            applyFilters();
        }

        function applyFilters() {
            const input = document.getElementById('search-input');
            const filter = document.getElementById('filter-status');
            if (!input || !filter) return;

            const dataCache = (currentView === 'topups') ? topupDataCache : withdrawalDataCache;
            const tableId = (currentView === 'topups') ? 'topup-table-body' : 'withdrawal-table-body';

            const keyword = input.value.toLowerCase().trim();
            const status = filter.value;
            let filteredData = [...dataCache];

            if (status !== 'all') {
                filteredData = filteredData.filter(item => item.status === status);
            }

            if (keyword) {
                filteredData = filteredData.filter(item => {
                    const siswaName = item.siswa ? item.siswa.nama.toLowerCase() : '';
                    const itemId = item.id.toString();
                    return siswaName.includes(keyword) || itemId.includes(keyword);
                });
            }

            renderRequestTable(filteredData, tableId);
        }

        function setupStaticEventListeners() {
            Object.keys(menus).forEach(key => {
                const menu = menus[key];
                if (menu) {
                    menu.addEventListener('click', (e) => {
                        e.preventDefault();
                        switchView(key);
                    });
                }
            });

            if (viewContainer) {
                viewContainer.addEventListener('click', function(e) {
                    const id = e.target.dataset.id;
                    const studentId = e.target.dataset.studentId;
                    const type = currentView;

                    if (id && e.target.classList.contains('approve-btn')) {
                        openConfirmationModal(type, id, 'completed');
                    }
                    if (id && e.target.classList.contains('reject-btn')) {
                        openConfirmationModal(type, id, 'rejected');
                    }
                    if (studentId && e.target.classList.contains('detail-btn')) {
                        showStudentDetail(studentId);
                    }
                });
            }

            // Dashboard export/print buttons
            document.addEventListener('click', function(e) {
                if (e.target.id === 'export-summary-btn') {
                    generateSummaryPDF(false);
                }
                if (e.target.id === 'print-summary-btn') {
                    generateSummaryPDF(true);
                }
            });

            if (confirmActionButton) {
                confirmActionButton.addEventListener('click', handleConfirmAction);
            }

            if (cancelActionButton) {
                cancelActionButton.addEventListener('click', () => {
                    processRequestModal.classList.add('hidden');
                });
            }

            // Student Detail Modal Events
            if (closeStudentDetailBtn) {
                closeStudentDetailBtn.addEventListener('click', () => {
                    studentDetailModal.classList.add('hidden');
                    window.currentStudentData = null;
                });
            }

            if (printStudentDetailBtn) {
                printStudentDetailBtn.addEventListener('click', () => generateStudentDetailPDF(true));
            }

            if (exportStudentDetailBtn) {
                exportStudentDetailBtn.addEventListener('click', () => generateStudentDetailPDF(false));
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (!processRequestModal.classList.contains('hidden')) {
                        processRequestModal.classList.add('hidden');
                    }
                    if (!studentDetailModal.classList.contains('hidden')) {
                        studentDetailModal.classList.add('hidden');
                        window.currentStudentData = null;
                    }
                }
            });

            processRequestModal.addEventListener('click', function(e) {
                if (e.target === processRequestModal) {
                    processRequestModal.classList.add('hidden');
                }
            });

            studentDetailModal.addEventListener('click', function(e) {
                if (e.target === studentDetailModal) {
                    studentDetailModal.classList.add('hidden');
                    window.currentStudentData = null;
                }
            });

            if (logoutBtnEl) {
                logoutBtnEl.addEventListener('click', (e) => {
                    e.preventDefault();
                    handleLogout();
                });
            }
        }

        // --- 7. INITIAL LOAD & SETUP INFO USER ---
        if (userInitialEl && user && user.username) {
            userInitialEl.textContent = user.username.charAt(0).toUpperCase();
        }
        if (userUsernameEl && user && user.username) {
            userUsernameEl.textContent = user.username;
        }

        try {
            init();
        } catch (error) {
            console.error('Error during initialization:', error);
            showToast('Terjadi kesalahan saat memuat aplikasi.', 'error');
        }
    });
</script>
@endpush
