<?php
require_once '../config.php';

// Cek apakah user adalah kesiswaan
if (!isKesiswaan()) {
    redirect('../login.php');
}

// Ambil statistik
$total_pengaduan = $conn->query("SELECT COUNT(*) as total FROM pengaduan")->fetch_assoc()['total'];
$pengaduan_selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'selesai'")->fetch_assoc()['total'];
$pengaduan_diproses = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'diproses'")->fetch_assoc()['total'];
$pengaduan_menunggu = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'menunggu'")->fetch_assoc()['total'];

// Pengaduan bulan ini
$bulan_ini = date('m');
$tahun_ini = date('Y');
$pengaduan_bulan_ini = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE MONTH(tanggal_pengaduan) = $bulan_ini AND YEAR(tanggal_pengaduan) = $tahun_ini")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kesiswaan - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-purple-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Dashboard Kesiswaan</h1>
            <div class="flex items-center space-x-4">
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-700 px-4 py-2 rounded text-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <!-- Sidebar -->
        <div class="flex gap-4">
            <div class="w-64 bg-white rounded-lg shadow p-4">
                <h3 class="font-bold mb-4">Menu</h3>
                <ul class="space-y-2">
                    <li><a href="dashboard.php" class="block p-2 bg-purple-100 rounded">Dashboard</a></li>
                    <li><a href="kelola_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Kelola Pengaduan</a></li>
                    <li><a href="chat.php" class="block p-2 hover:bg-gray-100 rounded">Chat dengan Siswa</a></li>
                    <li><a href="laporan.php" class="block p-2 hover:bg-gray-100 rounded">Laporan</a></li>
                    <li><a href="statistik.php" class="block p-2 hover:bg-gray-100 rounded">Statistik</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-6">Dashboard Kesiswaan</h2>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Total Pengaduan</h3>
                        <p class="text-3xl font-bold text-blue-600"><?php echo $total_pengaduan; ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Selesai</h3>
                        <p class="text-3xl font-bold text-green-600"><?php echo $pengaduan_selesai; ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Diproses</h3>
                        <p class="text-3xl font-bold text-yellow-600"><?php echo $pengaduan_diproses; ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Menunggu</h3>
                        <p class="text-3xl font-bold text-red-600"><?php echo $pengaduan_menunggu; ?></p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <a href="kelola_pengaduan.php?status=menunggu" class="bg-red-500 hover:bg-red-600 text-white p-6 rounded-lg text-center">
                        <div class="text-3xl mb-2">⏰</div>
                        <h4 class="font-bold">Pengaduan Menunggu</h4>
                        <p class="text-2xl font-bold mt-2"><?php echo $pengaduan_menunggu; ?></p>
                    </a>
                    <a href="chat.php" class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-lg text-center">
                        <div class="text-3xl mb-2">💬</div>
                        <h4 class="font-bold">Chat dengan Siswa</h4>
                        <p class="text-sm mt-2">Tanggapi pengaduan via chat</p>
                    </a>
                    <a href="laporan.php" class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-lg text-center">
                        <div class="text-3xl mb-2">📊</div>
                        <h4 class="font-bold">Laporan Bulanan</h4>
                        <p class="text-sm mt-2">Lihat statistik lengkap</p>
                    </a>
                </div>

                <!-- Chart -->
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-bold mb-4">Statistik Pengaduan</h3>
                    <canvas id="pengaduanChart" width="400" height="200"></canvas>
                </div>

                <!-- Recent Pengaduan -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Pengaduan Terbaru</h3>
                        <a href="kelola_pengaduan.php" class="text-blue-600 hover:text-blue-800 text-sm">Lihat Semua →</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Siswa</th>
                                    <th class="px-4 py-2 text-left">Kelas</th>
                                    <th class="px-4 py-2 text-left">Judul</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent = $conn->query("SELECT p.*, u.nama_lengkap, u.kelas 
                                                      FROM pengaduan p 
                                                      JOIN users u ON p.id_siswa = u.id 
                                                      ORDER BY p.tanggal_pengaduan DESC 
                                                      LIMIT 5");
                                while ($row = $recent->fetch_assoc()):
                                ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2">#<?php echo $row['id']; ?></td>
                                    <td class="px-4 py-2"><?php echo $row['nama_lengkap']; ?></td>
                                    <td class="px-4 py-2"><?php echo $row['kelas']; ?></td>
                                    <td class="px-4 py-2"><?php echo $row['judul']; ?></td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 text-xs rounded-full 
                                            <?php 
                                            if ($row['status'] == 'selesai') echo 'bg-green-100 text-green-800';
                                            elseif ($row['status'] == 'diproses') echo 'bg-yellow-100 text-yellow-800';
                                            else echo 'bg-red-100 text-red-800';
                                            ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-2"><?php echo formatDate($row['tanggal_pengaduan']); ?></td>
                                    <td class="px-4 py-2">
                                        <div class="flex gap-2">
                                            <a href="detail_pengaduan.php?id=<?php echo $row['id']; ?>" 
                                               class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                Detail
                                            </a>
                                            <a href="chat.php?id=<?php echo $row['id']; ?>" 
                                               class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                                Chat
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Info Penting -->
                <div class="bg-purple-50 border-l-4 border-purple-400 p-4 mt-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-purple-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-purple-700">
                                <strong>Peran Kesiswaan:</strong> Anda bertanggung jawab untuk menangani semua pengaduan bullying dengan profesional, menjaga kerahasiaan siswa, dan memberikan solusi yang tepat.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart.js
        const ctx = document.getElementById('pengaduanChart').getContext('2d');
        const pengaduanChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Diproses', 'Menunggu'],
                datasets: [{
                    data: [<?php echo $pengaduan_selesai; ?>, <?php echo $pengaduan_diproses; ?>, <?php echo $pengaduan_menunggu; ?>],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(250, 204, 21, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        'rgba(34, 197, 94, 1)',
                        'rgba(250, 204, 21, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    </script>
</body>
</html>
