@extends('layouts.dashboardAdmin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('sidebar-menu')
    <a href="#" id="menu-dashboard" class="flex items-center px-4 py-3 text-gray-600 hover:bg-slate-100 rounded-lg">
        <i class="fa-solid fa-chart-pie w-5 h-5 mr-3 text-slate-500"></i>
        <span>Dashboard</span>
    </a>
    <a href="#" id="menu-users" class="flex items-center px-4 py-3 mt-2 text-gray-600 hover:bg-slate-100 rounded-lg">
        <i class="fa-solid fa-users-gear w-5 h-5 mr-3 text-slate-500"></i>
        <span>Manajemen User</span>
    </a>
    <a href="#" id="menu-siswa" class="flex items-center px-4 py-3 mt-2 text-gray-600 hover:bg-slate-100 rounded-lg">
        <i class="fa-solid fa-address-card w-5 h-5 mr-3 text-slate-500"></i>
        <span>Manajemen Siswa</span>
    </a>
    <a href="#" id="menu-keuangan"
        class="flex items-center px-4 py-3 mt-2 text-gray-600 hover:bg-slate-100 rounded-lg">
        <i class="fa-solid fa-file-invoice-dollar w-5 h-5 mr-3 text-slate-500"></i>
        <span>Laporan Keuangan</span>
    </a>
@endsection

@section('content')
    <div id="view-container">
        <div class="text-center py-20">
            <p class="text-gray-500">Memuat data dashboard...</p>
        </div>
    </div>

    {{-- Modal untuk Tambah/Edit akan dirender oleh JS di sini --}}
    <div id="modal-container"></div>

    {{-- Modal Konfirmasi Hapus (Statis) --}}
    <div id="delete-confirm-modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-60 z-50 overflow-y-auto">
        <div class="relative top-20 mx-auto p-6 border-0 w-full max-w-md shadow-xl rounded-2xl bg-white">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100"><i
                        class="fa-solid fa-triangle-exclamation text-2xl text-red-600"></i></div>
                <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Konfirmasi Penghapusan</h3>
                <div class="mt-2 px-2 py-3">
                    <p id="delete-modal-message" class="text-sm text-gray-500">Apakah Anda yakin? Tindakan ini tidak dapat
                        dibatalkan.</p>
                </div>
                <div class="px-2 py-3 space-y-2">
                    <button id="modal-confirm-delete-btn"
                        class="px-4 py-2.5 bg-red-600 text-white text-base font-semibold rounded-lg w-full shadow-sm hover:bg-red-700">Ya,
                        Hapus</button>
                    <button id="modal-cancel-delete-btn"
                        class="px-4 py-2.5 bg-slate-100 text-slate-800 text-base font-medium rounded-lg w-full shadow-sm hover:bg-slate-200">Batal</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. OTENTIKASI & INISIALISASI ---
            const token = localStorage.getItem('auth_token');
            const user = JSON.parse(localStorage.getItem('user'));
            if (!token || !user || !user.role || user.role.name !== 'admin') {
                localStorage.clear();
                window.location.href = '{{ route('login') }}';
                return;
            }
            const baseHeaders = {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            };
            let userDataCache = [],
                siswaDataCache = [],
                roleDataCache = [],
                topupDataCache = [],
                withdrawalDataCache = [],
                transaksiDataCache = [];
            let currentView = 'dashboard';
            let financeChart = null; // Deklarasi variabel chart

            // --- 2. DOM ELEMENTS ---
            const pageTitle = document.getElementById('page-title');
            const viewContainer = document.getElementById('view-container');
            const modalContainer = document.getElementById('modal-container');
            const menus = {
                dashboard: document.getElementById('menu-dashboard'),
                users: document.getElementById('menu-users'),
                siswa: document.getElementById('menu-siswa'),
                keuangan: document.getElementById('menu-keuangan')
            };
            const deleteConfirmModal = document.getElementById('delete-confirm-modal');
            const deleteModalMessage = document.getElementById('delete-modal-message');
            const confirmDeleteBtn = document.getElementById('modal-confirm-delete-btn');
            const cancelDeleteBtn = document.getElementById('modal-cancel-delete-btn');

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
                const toastContainer = document.getElementById('toast-container');
                if (!toastContainer) {
                    const container = document.createElement('div');
                    container.id = 'toast-container';
                    container.className = 'fixed bottom-5 right-5 z-50 space-y-2 w-80';
                    document.body.appendChild(container);
                }
                const toast = document.createElement('div');
                const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
                const icon = type === 'success' ?
                    `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>` :
                    `<svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
                toast.className =
                    `flex items-center px-4 py-3 rounded-lg text-white shadow-lg transform transition-all duration-300 opacity-0 -translate-y-2 ${bgColor}`;
                toast.innerHTML = `${icon}<span>${message}</span>`;
                document.getElementById('toast-container').appendChild(toast);
                setTimeout(() => toast.classList.remove('opacity-0', '-translate-y-2'), 50);
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                }, 4000);
            }

            async function apiCall(url, options = {}) {
                try {
                    const response = await fetch(url, {
                        ...options,
                        headers: {
                            ...baseHeaders,
                            ...options.headers
                        }
                    });
                    if (response.status === 204) return null;
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Terjadi kesalahan pada server.');
                    return data;
                } catch (error) {
                    showToast(error.message, 'error');
                    throw error;
                }
            }

            async function handleLogout() {
                try {
                    await apiCall('/api/logout', {
                        method: 'POST'
                    });
                } catch (e) {
                    console.error("Logout failed:", e);
                } finally {
                    localStorage.clear();
                    window.location.href = '{{ route('login') }}';
                }
            }

            // Ganti fungsi getDashboardViewHTML yang lama dengan ini:
            // Ganti fungsi getDashboardViewHTML yang lama dengan ini:
            const getDashboardViewHTML = () => `
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Baris 1: Fokus Keuangan -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center">
            <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-red-100"><i class="fa-solid fa-cash-register text-2xl text-red-600"></i></div>
            <div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Penjualan Hari Ini</h3><p id="total-transaksi-hari-ini" class="text-3xl font-bold text-slate-900 mt-1">...</p></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center">
            <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-green-100"><i class="fa-solid fa-wallet text-2xl text-green-600"></i></div>
            <div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Total Pemasukan (Top Up)</h3><p id="total-topup" class="text-3xl font-bold text-slate-900 mt-1">...</p></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center">
            <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-amber-100"><i class="fa-solid fa-money-bill-transfer text-2xl text-amber-600"></i></div>
            <div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Total Penarikan Dana</h3><p id="total-withdrawal" class="text-3xl font-bold text-slate-900 mt-1">...</p></div>
        </div>

        <!-- Baris 2: Fokus Inventaris -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center">
            <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-purple-100"><i class="fa-solid fa-boxes-stacked text-2xl text-purple-600"></i></div>
            <div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Item Terjual (Hari Ini)</h3><p id="item-terjual-hari-ini" class="text-3xl font-bold text-slate-900 mt-1">...</p></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center">
            <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-sky-100"><i class="fa-solid fa-box-open text-2xl text-sky-600"></i></div>
            <div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Barang Tersedia</h3><p id="barang-tersedia" class="text-3xl font-bold text-slate-900 mt-1">...</p></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center">
            <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-gray-200"><i class="fa-solid fa-box text-2xl text-gray-500"></i></div>
            <div class="ml-4"><h3 class="text-sm font-medium text-gray-500">Barang Habis</h3><p id="barang-habis" class="text-3xl font-bold text-slate-900 mt-1">...</p></div>
        </div>
    </div>`;
            const getTableViewHTML = (title, description, buttonId, buttonText, searchPlaceholder, tableHeaders,
                    tableBodyId) =>
                `<div class="space-y-6"><div><div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4"><div><h2 class="text-2xl font-semibold text-slate-800">${title}</h2><p class="text-gray-500">${description}</p></div><button id="${buttonId}" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-sky-500 text-white font-medium rounded-lg shadow-sm hover:bg-sky-600 transition-colors"><i class="fa-solid fa-plus mr-2"></i>${buttonText}</button></div></div><div class="bg-white rounded-xl shadow-sm p-4 border border-slate-100"><input type="text" id="search-input" placeholder="${searchPlaceholder}" class="w-full sm:w-1/2 lg:w-1/3 px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white"></div><div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-100"><div class="overflow-x-auto"><table class="w-full"><thead class="bg-slate-50"><tr>${tableHeaders}</tr></thead><tbody id="${tableBodyId}" class="divide-y divide-slate-200"></tbody></table></div></div></div>`;
            const getModalHTML = (title, formId, formContent, buttonText) =>
                `<div class="fixed inset-0 bg-gray-900 bg-opacity-60 z-50 overflow-y-auto"><div class="relative mx-auto my-12 p-6 w-full max-w-lg shadow-xl rounded-2xl bg-white"><form id="${formId}"><h3 class="text-xl font-bold text-slate-800 mb-6">${title}</h3><div class="space-y-4">${formContent}</div><div class="flex items-center justify-end gap-4 mt-8"><button type="button" class="modal-cancel-btn px-4 py-2 bg-slate-100 text-slate-800 font-medium rounded-lg hover:bg-slate-200">Batal</button><button type="submit" class="px-4 py-2 bg-sky-600 text-white font-medium rounded-lg hover:bg-sky-700">${buttonText}</button></div></form></div></div>`;
            const getKeuanganViewHTML = () =>
                `<div class="space-y-8"><div><h3 class="text-xl font-semibold text-gray-700 mb-4">Riwayat Top Up</h3><div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-100"><div class="overflow-x-auto"><table class="w-full"><thead class="bg-slate-50"><tr><th class="px-6 py-3 text-left text-xs font-medium uppercase">ID</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Tanggal</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Siswa</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Jumlah</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Status</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Bank</th></tr></thead><tbody id="topup-table-body" class="divide-y divide-slate-200"></tbody></table></div></div></div><div><h3 class="text-xl font-semibold text-gray-700 mb-4">Riwayat Penarikan</h3><div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-100"><div class="overflow-x-auto"><table class="w-full"><thead class="bg-slate-50"><tr><th class="px-6 py-3 text-left text-xs font-medium uppercase">ID</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Tanggal</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Siswa</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Jumlah</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Status</th><th class="px-6 py-3 text-left text-xs font-medium uppercase">Bank</th></tr></thead><tbody id="withdrawal-table-body" class="divide-y divide-slate-200"></tbody></table></div></div></div>`;

            function renderFinanceChart(chartData) {
                const ctx = document.getElementById('finance-chart');
                if (!ctx) return;
                if (financeChart) {
                    financeChart.destroy();
                }
                financeChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                                label: 'Pemasukan (Top Up)',
                                data: chartData.pemasukan,
                                borderColor: 'rgb(34, 197, 94)',
                                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                                fill: true,
                                tension: 0.4
                            },
                            {
                                label: 'Pengeluaran (Penjualan)',
                                data: chartData.pengeluaran,
                                borderColor: 'rgb(239, 68, 68)',
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                fill: true,
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + (value / 1000) + 'k';
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.parsed.y !== null) {
                                            label += formatCurrency(context.parsed.y);
                                        }
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Ganti fungsi switchView yang lama dengan ini:
            function switchView(viewToShow) {
                currentView = viewToShow;
                Object.keys(menus).forEach(key => {
                    const menu = menus[key];
                    if (!menu) return;
                    const isActive = key === viewToShow;
                    const activeClasses = ['text-white', 'bg-gradient-to-r', 'from-sky-500', 'to-blue-600',
                        'shadow-lg'
                    ];
                    const inactiveClasses = ['text-gray-600', 'hover:bg-slate-100'];
                    menu.classList.remove(...(isActive ? inactiveClasses : activeClasses));
                    menu.classList.add(...(isActive ? activeClasses : inactiveClasses));
                });
                pageTitle.textContent = menus[viewToShow] ? menus[viewToShow].textContent.trim() : 'Dashboard';
                viewContainer.innerHTML = '<div class="text-center p-8 text-gray-500">Memuat data...</div>';

                switch (currentView) {
                    case 'dashboard':
                        viewContainer.innerHTML = getDashboardViewHTML();
                        loadDashboardStats();
                        break;
                    case 'users':
                        viewContainer.innerHTML = getTableViewHTML('Manajemen Pengguna',
                            'Kelola semua akun pengguna dalam sistem.', 'add-user-btn', 'Tambah User',
                            'Cari username...',
                            `<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terdaftar</th><th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>`,
                            'user-table-body');
                        renderUserTable(userDataCache);
                        setupSearchListeners();
                        break;
                    case 'siswa':
                        viewContainer.innerHTML = getTableViewHTML('Manajemen Data Siswa',
                            'Kelola semua data siswa yang terdaftar.', 'add-siswa-btn', 'Tambah Siswa',
                            'Cari nama siswa atau NIS...',
                            `<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Akun Terkait</th><th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>`,
                            'siswa-table-body');
                        renderSiswaTable(siswaDataCache);
                        setupSearchListeners();
                        break;
                    case 'keuangan':
                        viewContainer.innerHTML = getKeuanganViewHTML();
                        // [PERBAIKAN] Panggil ulang fungsi load untuk memastikan data segar
                        Promise.all([loadTopups(), loadWithdrawals(), loadTransaksi()]).then(() => {
                            renderKeuanganTables();
                        });
                        break;
                }
            }

            // Ganti fungsi loadDashboardStats yang lama dengan ini:
            async function loadDashboardStats() {
                try {
                    const data = await apiCall('/api/admin/dashboard-stats');

                    if (data) {
                        // Mengisi 6 elemen sesuai dengan ID yang ada di getDashboardViewHTML
                        document.getElementById('total-transaksi-hari-ini').textContent = formatCurrency(data
                            .total_transaksi_hari_ini || 0);
                        document.getElementById('total-topup').textContent = formatCurrency(data.total_topup ||
                            0);
                        document.getElementById('total-withdrawal').textContent = formatCurrency(data
                            .total_withdrawal || 0);
                        document.getElementById('item-terjual-hari-ini').textContent = data
                            .item_terjual_hari_ini || 0;
                        document.getElementById('barang-tersedia').textContent = data.barang_tersedia || 0;
                        document.getElementById('barang-habis').textContent = data.barang_habis || 0;
                    }
                } catch (error) {
                    showToast('Gagal memuat data dashboard.', 'error');
                }
            }

            async function loadUsers() {
                userDataCache = await apiCall('/api/admin/users') || [];
            }
            async function loadRoles() {
                roleDataCache = await apiCall('/api/admin/roles-list') || [];
            }

            function renderUserTable(users) {
                const tableBody = document.getElementById('user-table-body');
                if (!tableBody) return;
                tableBody.innerHTML = users.map(u =>
                    `<tr data-user-id="${u.id}"><td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">${u.username}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${u.role ? u.role.name : 'N/A'}</td><td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDate(u.created_at)}</td><td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"><button class="edit-btn text-sky-600 hover:text-sky-800 font-semibold">Edit</button><button class="delete-btn text-red-600 hover:text-red-800 font-semibold ml-4">Hapus</button></td></tr>`
                ).join('');
            }

            function openUserModal(userToEdit = null) {
                const isEdit = userToEdit !== null;
                const roleOptions = roleDataCache.map(role =>
                    `<option value="${role.id}" ${isEdit && userToEdit.role_id == role.id ? 'selected' : ''}>${role.name}</option>`
                ).join('');
                const formContent =
                    `<div><label for="username" class="block text-sm font-medium text-gray-700">Username</label><input type="text" id="username" value="${isEdit ? userToEdit.username : ''}" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500"></div><div><label for="password" class="block text-sm font-medium text-gray-700">Password</label><input type="password" id="password" ${!isEdit ? 'required' : ''} class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500"><p class="text-xs text-gray-500 mt-1">${isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : ''}</p></div><div><label for="role_id" class="block text-sm font-medium text-gray-700">Role</label><select id="role_id" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500">${roleOptions}</select></div>`;
                modalContainer.innerHTML = getModalHTML(isEdit ? 'Edit User' : 'Tambah User Baru', 'user-form',
                    formContent, 'Simpan');
                document.getElementById('user-form').addEventListener('submit', (e) => handleUserFormSubmit(e,
                    userToEdit ? userToEdit.id : null));
                document.querySelector('.modal-cancel-btn').addEventListener('click', () => modalContainer
                    .innerHTML = '');
            }
            async function handleUserFormSubmit(e, userId) {
                e.preventDefault();
                const isEdit = userId !== null;
                const url = isEdit ? `/api/admin/users/${userId}` : '/api/admin/users';
                const method = isEdit ? 'PUT' : 'POST';
                const payload = {
                    username: document.getElementById('username').value,
                    role_id: document.getElementById('role_id').value
                };
                const password = document.getElementById('password').value;
                if (password) payload.password = password;
                try {
                    await apiCall(url, {
                        method,
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    showToast(`User berhasil ${isEdit ? 'diperbarui' : 'dibuat'}!`);
                    modalContainer.innerHTML = '';
                    await loadUsers();
                    renderUserTable(userDataCache);
                } catch (error) {}
            }

            function deleteUser(userId, username) {
                deleteModalMessage.innerHTML =
                    `Apakah Anda yakin ingin menghapus user <strong class="text-slate-800">${username}</strong>? Tindakan ini tidak dapat dibatalkan.`;
                confirmDeleteBtn.onclick = () => handleConfirmDelete('user', userId);
                deleteConfirmModal.classList.remove('hidden');
            }

            async function loadSiswa() {
                siswaDataCache = await apiCall('/api/admin/siswa') || [];
            }

            function renderSiswaTable(siswas) {
                const tableBody = document.getElementById('siswa-table-body');
                if (!tableBody) return;
                tableBody.innerHTML = siswas.map(s =>
                    `<tr data-siswa-id="${s.id}"><td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">${s.nama}</td><td class="px-6 py-4 text-sm text-gray-500">${s.nis}</td><td class="px-6 py-4 text-sm text-gray-500">${s.kelas}</td><td class="px-6 py-4 text-sm">${s.user ? `<span class="font-semibold text-slate-700">${s.user.username}</span>` : '<span class="text-xs font-semibold text-red-600 bg-red-100 px-2 py-1 rounded-full">Tidak Terkait</span>'}</td><td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"><button class="edit-btn text-sky-600 hover:text-sky-800 font-semibold">Edit</button><button class="delete-btn text-red-600 hover:text-red-800 font-semibold ml-4">Hapus</button></td></tr>`
                ).join('');
            }

            function openSiswaModal(siswaToEdit = null) {
                const isEdit = siswaToEdit !== null;
                const userSiswa = userDataCache.filter(u => u.role.name === 'siswa' && (isEdit ? (u.id ===
                    siswaToEdit.user_id || !u.siswa) : !u.siswa));
                const userOptions = userSiswa.map(u =>
                    `<option value="${u.id}" ${isEdit && u.id === siswaToEdit.user_id ? 'selected' : ''}>${u.username}</option>`
                ).join('');
                const formContent =
                    `<div><label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label><input type="text" id="nama" value="${isEdit ? siswaToEdit.nama : ''}" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500"></div><div class="grid grid-cols-2 gap-4"><div><label for="nis" class="block text-sm font-medium text-gray-700">NIS</label><input type="text" id="nis" value="${isEdit ? siswaToEdit.nis : ''}" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500"></div><div><label for="kelas" class="block text-sm font-medium text-gray-700">Kelas</label><input type="text" id="kelas" value="${isEdit ? siswaToEdit.kelas : ''}" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500"></div></div><div><label for="user_id" class="block text-sm font-medium text-gray-700">Tautkan ke Akun User Siswa</label><select id="user_id" required class="mt-1 block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500"><option value="">Pilih Akun</option>${userOptions}</select><p class="text-xs text-gray-500 mt-1">Hanya menampilkan user 'siswa' yang belum ditautkan.</p></div>`;
                modalContainer.innerHTML = getModalHTML(isEdit ? 'Edit Data Siswa' : 'Tambah Siswa Baru',
                    'siswa-form', formContent, 'Simpan');
                document.getElementById('siswa-form').addEventListener('submit', (e) => handleSiswaFormSubmit(e,
                    siswaToEdit ? siswaToEdit.id : null));
                document.querySelector('.modal-cancel-btn').addEventListener('click', () => modalContainer
                    .innerHTML = '');
            }
            async function handleSiswaFormSubmit(e, siswaId) {
                e.preventDefault();
                const isEdit = siswaId !== null;
                const url = isEdit ? `/api/admin/siswa/${siswaId}` : '/api/admin/siswa';
                const method = isEdit ? 'PUT' : 'POST';
                const payload = {
                    nama: document.getElementById('nama').value,
                    nis: document.getElementById('nis').value,
                    kelas: document.getElementById('kelas').value,
                    user_id: document.getElementById('user_id').value
                };
                try {
                    await apiCall(url, {
                        method,
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    showToast(`Data siswa berhasil ${isEdit ? 'diperbarui' : 'dibuat'}!`);
                    modalContainer.innerHTML = '';
                    await Promise.all([loadSiswa(), loadUsers()]);
                    renderSiswaTable(siswaDataCache);
                } catch (error) {}
            }

            function deleteSiswa(siswaId, namaSiswa) {
                deleteModalMessage.innerHTML =
                    `Apakah Anda yakin ingin menghapus data siswa <strong class="text-slate-800">${namaSiswa}</strong>? Ini juga akan menghapus akun user yang tertaut.`;
                confirmDeleteBtn.onclick = () => handleConfirmDelete('siswa', siswaId);
                deleteConfirmModal.classList.remove('hidden');
            }

            async function handleConfirmDelete(type, id) {
                const originalText = confirmDeleteBtn.textContent;
                confirmDeleteBtn.disabled = true;
                confirmDeleteBtn.textContent = 'Menghapus...';
                try {
                    if (type === 'user') {
                        await apiCall(`/api/admin/users/${id}`, {
                            method: 'DELETE'
                        });
                        showToast('User berhasil dihapus.');
                        await loadUsers();
                        renderUserTable(userDataCache);
                    } else if (type === 'siswa') {
                        await apiCall(`/api/admin/siswa/${id}`, {
                            method: 'DELETE'
                        });
                        showToast('Data siswa berhasil dihapus.');
                        await Promise.all([loadSiswa(), loadUsers()]);
                        renderSiswaTable(siswaDataCache);
                    }
                } catch (error) {} finally {
                    confirmDeleteBtn.disabled = false;
                    confirmDeleteBtn.textContent = 'Ya, Hapus';
                    deleteConfirmModal.classList.add('hidden');
                }
            }

            // --- Manajemen Keuangan ---
            async function loadTopups() {
                topupDataCache = await apiCall('/api/admin/topups') || [];
            }
            async function loadWithdrawals() {
                withdrawalDataCache = await apiCall('/api/admin/withdrawals') || [];
            }
            async function loadTransaksi() {
                transaksiDataCache = await apiCall('/api/admin/transaksi') || [];
            }

            function renderKeuanganTables() {
                renderTable(document.getElementById('topup-table-body'), topupDataCache, (t) =>
                    `<tr><td class="px-6 py-4 text-sm font-medium text-gray-900">#${t.id}</td><td class="px-6 py-4 text-sm text-gray-500">${formatDate(t.created_at)}</td><td class="px-6 py-4 text-sm text-gray-800">${t.siswa ? t.siswa.nama : 'N/A'}</td><td class="px-6 py-4 text-sm text-gray-800">${formatCurrency(t.jumlah)}</td><td class="px-6 py-4 text-sm">${t.status}</td><td class="px-6 py-4 text-sm text-gray-500">${t.user ? t.user.username : '-'}</td></tr>`
                );
                renderTable(document.getElementById('withdrawal-table-body'), withdrawalDataCache, (w) =>
                    `<tr><td class="px-6 py-4 text-sm font-medium text-gray-900">#${w.id}</td><td class="px-6 py-4 text-sm text-gray-500">${formatDate(w.created_at)}</td><td class="px-6 py-4 text-sm text-gray-800">${w.siswa ? w.siswa.nama : 'N/A'}</td><td class="px-6 py-4 text-sm text-gray-800">${formatCurrency(w.jumlah)}</td><td class="px-6 py-4 text-sm">${w.status}</td><td class="px-6 py-4 text-sm text-gray-500">${w.user ? w.user.username : '-'}</td></tr>`
                );
                renderTable(document.getElementById('transaksi-table-body'), transaksiDataCache, (t) =>
                    `<tr><td class="px-6 py-4 text-sm font-medium text-gray-900">#${t.id}</td><td class="px-6 py-4 text-sm text-gray-500">${formatDate(t.created_at)}</td><td class="px-6 py-4 text-sm text-gray-800">${t.siswa ? t.siswa.nama : 'Siswa Dihapus'}</td><td class="px-6 py-4 text-sm font-semibold text-slate-900">${formatCurrency(t.total)}</td></tr>`
                );
            }

            // [PERBAIKAN KRITIS] Fungsi renderTable dibuat anti-error
            function renderTable(tbody, data, rowTemplate) {
                if (!tbody) return;
                const dataArray = Array.isArray(data) ? data : [];
                if (dataArray.length === 0) {
                    const colspan = tbody.closest('table')?.querySelector('thead th')?.length || 6;
                    tbody.innerHTML =
                        `<tr><td colspan="${colspan}" class="text-center p-8 text-gray-500">Tidak ada data ditemukan.</td></tr>`;
                    return;
                }
                tbody.innerHTML = dataArray.map(rowTemplate).join('');
            }

            // --- 7. EVENT LISTENERS ---
            function setupEventListeners() {
                Object.keys(menus).forEach(key => {
                    if (menus[key]) menus[key].addEventListener('click', (e) => {
                        e.preventDefault();
                        switchView(key);
                    });
                });
                viewContainer.addEventListener('click', function(e) {
                    if (e.target.id === 'add-user-btn') openUserModal();
                    if (e.target.id === 'add-siswa-btn') openSiswaModal();
                    const userRow = e.target.closest('tr[data-user-id]');
                    if (userRow) {
                        const userId = userRow.dataset.userId;
                        const user = userDataCache.find(u => u.id == userId);
                        if (user && e.target.classList.contains('edit-btn')) openUserModal(user);
                        if (user && e.target.classList.contains('delete-btn')) deleteUser(user.id, user
                            .username);
                    }
                    const siswaRow = e.target.closest('tr[data-siswa-id]');
                    if (siswaRow) {
                        const siswaId = siswaRow.dataset.siswaId;
                        const siswa = siswaDataCache.find(s => s.id == siswaId);
                        if (siswa && e.target.classList.contains('edit-btn')) openSiswaModal(siswa);
                        if (siswa && e.target.classList.contains('delete-btn')) deleteSiswa(siswa.id, siswa
                            .nama);
                    }
                });
                if (cancelDeleteBtn) cancelDeleteBtn.addEventListener('click', () => deleteConfirmModal.classList
                    .add('hidden'));
            }

            function setupSearchListeners() {
                const searchInput = document.getElementById('search-input');
                if (!searchInput) return;
                searchInput.addEventListener('input', e => {
                    const keyword = e.target.value.toLowerCase();
                    if (currentView === 'users') {
                        renderUserTable(userDataCache.filter(u => u.username.toLowerCase().includes(
                            keyword)));
                    }
                    if (currentView === 'siswa') {
                        renderSiswaTable(siswaDataCache.filter(s => s.nama.toLowerCase().includes(
                            keyword) || s.nis.includes(keyword)));
                    }
                });
            }

            // --- 8. INITIAL LOAD ---
            async function main() {
                const userInitialEl = document.getElementById('user-initial');
                const userUsernameEl = document.getElementById('user-username');
                const logoutBtnEl = document.getElementById('logout-btn');
                if (userInitialEl) userInitialEl.textContent = user.username.charAt(0).toUpperCase();
                if (userUsernameEl) userUsernameEl.textContent = user.username;
                if (logoutBtnEl) logoutBtnEl.addEventListener('click', handleLogout);
                setupEventListeners();
                await Promise.all([loadUsers(), loadRoles(), loadSiswa(), loadTopups(), loadWithdrawals(),
                    loadTransaksi()
                ]);
                switchView('dashboard');
            }
            main();
        });
    </script>
@endpush
