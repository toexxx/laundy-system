<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #DDAF22 0%, #977510ff 100%);
        }
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-left: 4px solid #3b82f6;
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
                    <a href="/dashboard" class="flex items-center space-x-3 p-3 bg-yellow-700 rounded-lg ">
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
                    <a href="/status-orderan" class="flex items-center space-x-3 p-3 hover:bg-yellow-700 rounded-lg transition">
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
                        <p class="text-sm font-medium"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-yellow-200 text-xs">Admin</p>
                        <p class="text-blue-200 text-xs"><?php echo e(Auth::user()->role); ?></p>
                    </div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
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
                    <h1 class="text-2xl font-bold text-gray-800">Dasbord</h1>
                    <p class="text-gray-600">Selamat datang di Sistem Manajemen Laundry</p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- Total Pelanggan -->
                    <div class="stat-card rounded-lg shadow-sm p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Pelanggan</p>
                                <p class="text-3xl font-bold text-gray-800">12</p>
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
                                <p class="text-gray-500 text-sm">Orderan Aktif</p>
                                <p class="text-3xl font-bold text-gray-800">12</p>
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
                                <p class="text-gray-500 text-sm">Selesai Hari Ini</p>
                                <p class="text-3xl font-bold text-gray-800">12</p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Pendapatan Minggu Ini -->
                    <div class="stat-card rounded-lg shadow-sm p-6 border-l-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Pendapatan Minggu Ini</p>
                                <p class="text-3xl font-bold text-gray-800">Rp 1.250.000</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart Section -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Pendapatan Harian</h2>
                    <div class="bg-gray-100 rounded-lg p-8 text-center">
                        <i class="fas fa-chart-bar text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-500">Chart akan ditampilkan di sini</p>
                        <p class="text-sm text-gray-400 mt-2">Integrasi chart JavaScript</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\laundry-system\resources\views/dashboard.blade.php ENDPATH**/ ?>