<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Orderan - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #DDAF22 0%, #977510 100%);
        }
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-left: 4px solid #3b82f6;
        }
        .status-badge {
            @apply px-3 py-1 rounded-full text-xs font-semibold;
        }
        .status-diterima { @apply bg-blue-100 text-blue-800; }
        .status-dicuci { @apply bg-purple-100 text-purple-800; }
        .status-setrika { @apply bg-yellow-100 text-yellow-800; }
        .status-selesai { @apply bg-green-100 text-green-800; }
        .status-diambil { @apply bg-gray-100 text-gray-800; }
        
        .btn-primary {
            @apply bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <div class="sidebar w-64 min-h-screen text-white">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-tshirt text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Laundry System</h1>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="space-y-2">
                    <a href="/dashboard" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Dasbord</span>
                    </a>
                    <a href="/pelanggan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-users w-5"></i>
                        <span>Pelanggan</span>
                    </a>
                    <a href="/orderan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-list w-5"></i>
                        <span>Orderan</span>
                    </a>
                    <a href="/status-orderan" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg">
                        <i class="fas fa-tasks w-5"></i>
                        <span>Status Orderan</span>
                    </a>
                    <a href="/pembayaran" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Pembayaran</span>
                    </a>
                    <a href="/laporan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
                        <i class="fas fa-chart-pie w-5"></i>
                        <span>Laporan</span>
                    </a>
                </nav>
            </div>

            <!-- User Info & Logout -->
            <div class="absolute bottom-0 w-64 p-4 border-t border-yellow-500">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-8 h-8 bg-blue-400 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">Akbar</p>
                        <p class="text-yellow-200 text-xs">Admin</p>
                    </div>
                </div>
                <form method="POST" action="/logout">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full flex items-center space-x-2 p-2 text-red-300 hover:text-red-100 hover:bg-red-600 rounded transition">
                        <i class="fas fa-sign-out-alt w-4"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">Status Orderan</h1>
                    <p class="text-gray-600">Kelola status dan tracking progress laundry</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
                    <!-- Total Pelanggan -->
                    <div class="stat-card rounded-lg shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Pelanggan</p>
                                <p class="text-3xl font-bold text-gray-800">8</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Orderan Aktif -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Orderan</p>
                                <p class="text-3xl font-bold text-gray-800">5</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-list text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Selesai Hari Ini -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-yellow-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Pembayaran</p>
                                <p class="text-3xl font-bold text-gray-800">3</p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-money-bill-wave text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Status Orderan -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Status Orderan</p>
                                <p class="text-3xl font-bold text-gray-800">2</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-tasks text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-red-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Laporan</p>
                                <p class="text-3xl font-bold text-gray-800">1</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-chart-pie text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Section -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800">Data Status Orderan</h3>
                            <div class="flex space-x-3">
                                <input type="text" placeholder="Cari orderan..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64">
                                <button class="btn-primary" onclick="loadStatusOrderan()">
                                    <i class="fas fa-sync-alt mr-2"></i>Refresh
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NO. ORDER</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PELANGGAN</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TANGGAL MASUK</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">UPDATE TERAKHIR</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="statusTableBody">
                                <!-- Data akan di-load via JavaScript -->
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-spinner fa-spin text-blue-600 text-2xl mb-2"></i>
                                            <p class="text-gray-600">Memuat data status orderan...</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-700" id="paginationInfo">
                                Menampilkan 0 sampai 0 dari 0 hasil
                            </div>
                            <div class="flex space-x-2" id="paginationButtons">
                                <!-- Pagination buttons akan di-generate via JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript untuk load data -->
    <script>
        // Function untuk load data status orderan
        async function loadStatusOrderan() {
            try {
                const response = await fetch('/api/status-orderan');
                const result = await response.json();
                
                if (result.success) {
                    renderStatusTable(result.data);
                } else {
                    showError('Gagal memuat data status orderan');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Terjadi kesalahan saat memuat data');
            }
        }

        // Function untuk render tabel
        function renderStatusTable(data) {
            const tbody = document.getElementById('statusTableBody');
            
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-600">Belum ada data status orderan</p>
                                <p class="text-sm text-gray-500">Data akan muncul setelah ada orderan yang dibuat</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = data.map(item => `
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">${item.no_order || 'ORD-' + item.id_order}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${item.nama_pelanggan || 'Pelanggan'}</div>
                        <div class="text-sm text-gray-500">${item.no_telepon || '-'}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${formatDate(item.tanggal_masuk)}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="status-badge ${getStatusClass(item.status)}">
                            <i class="${getStatusIcon(item.status)} mr-1"></i>${getStatusText(item.status)}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${formatDateTime(item.updated_at)}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button class="btn-primary text-xs py-1 px-3" onclick="ubahStatus(${item.id_order})">
                            <i class="fas fa-edit mr-1"></i>Ubah Status
                        </button>
                    </td>
                </tr>
            `).join('');

            // Update pagination info
            document.getElementById('paginationInfo').textContent = 
                `Menampilkan 1 sampai ${data.length} dari ${data.length} hasil`;
        }

        // Helper functions
        function getStatusClass(status) {
            const statusMap = {
                'pending': 'status-diterima',
                'dicuci': 'status-dicuci',
                'disetrika': 'status-setrika',
                'selesai': 'status-selesai',
                'diambil': 'status-diambil',
                'Diterima': 'status-diterima',
                'Dicuci': 'status-dicuci',
                'Setrika': 'status-setrika',
                'Selesai': 'status-selesai',
                'Diambil': 'status-diambil'
            };
            return statusMap[status] || 'status-diterima';
        }

        function getStatusIcon(status) {
            const iconMap = {
                'pending': 'fas fa-clock',
                'dicuci': 'fas fa-soap',
                'disetrika': 'fas fa-tshirt',
                'selesai': 'fas fa-check',
                'diambil': 'fas fa-box',
                'Diterima': 'fas fa-clock',
                'Dicuci': 'fas fa-soap',
                'Setrika': 'fas fa-tshirt',
                'Selesai': 'fas fa-check',
                'Diambil': 'fas fa-box'
            };
            return iconMap[status] || 'fas fa-clock';
        }

        function getStatusText(status) {
            const textMap = {
                'pending': 'Diterima',
                'dicuci': 'Dicuci',
                'disetrika': 'Setrika',
                'selesai': 'Selesai',
                'diambil': 'Diambil'
            };
            return textMap[status] || status;
        }

        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        function formatDateTime(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function showError(message) {
            const tbody = document.getElementById('statusTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-500 text-2xl mb-2"></i>
                            <p class="text-red-600">${message}</p>
                            <button onclick="loadStatusOrderan()" class="btn-primary mt-2 text-sm">
                                <i class="fas fa-redo mr-1"></i>Coba Lagi
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }

        function ubahStatus(orderId) {
            alert('Fitur ubah status untuk order ID: ' + orderId);
            // TODO: Implement modal untuk ubah status
        }

        // Load data saat halaman terbuka
        document.addEventListener('DOMContentLoaded', loadStatusOrderan);
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\laundry-system\resources\views/status-orderan.blade.php ENDPATH**/ ?>