<?php
require_once '../config.php';

// Cek apakah user adalah admin
if (!isAdmin()) {
    redirect('../login.php');
}

// Ambil statistik
$total_pengaduan = $conn->query("SELECT COUNT(*) as total FROM pengaduan")->fetch_assoc()['total'];
$pengaduan_selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'selesai'")->fetch_assoc()['total'];
$pengaduan_diproses = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'diproses'")->fetch_assoc()['total'];
$pengaduan_menunggu = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'menunggu'")->fetch_assoc()['total'];

// Total users per role
$total_siswa = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'siswa'")->fetch_assoc()['total'];
$total_guru = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'guru'")->fetch_assoc()['total'];
$total_kesiswaan = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'kesiswaan'")->fetch_assoc()['total'];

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
    <title>Dashboard Admin - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Dashboard Admin</h1>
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
                    <li><a href="dashboard.php" class="block p-2 bg-blue-100 rounded">Dashboard</a></li>
                    <li><a href="kelola_user.php" class="block p-2 hover:bg-gray-100 rounded">Kelola User</a></li>
                    <li><a href="laporan.php" class="block p-2 hover:bg-gray-100 rounded">Laporan</a></li>
                    <li><a href="semua_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Semua Pengaduan</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-6">Dashboard Admin</h2>
                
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

                <!-- User Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Total Siswa</h3>
                        <p class="text-2xl font-bold text-purple-600"><?php echo $total_siswa; ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Total Guru</h3>
                        <p class="text-2xl font-bold text-indigo-600"><?php echo $total_guru; ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Total Kesiswaan</h3>
                        <p class="text-2xl font-bold text-pink-600"><?php echo $total_kesiswaan; ?></p>
                    </div>
                </div>

                <!-- Chart -->
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-bold mb-4">Statistik Pengaduan</h3>
                    <canvas id="pengaduanChart" width="400" height="200"></canvas>
                </div>

                <!-- Recent Pengaduan -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4">Pengaduan Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Siswa</th>
                                    <th class="px-4 py-2 text-left">Judul</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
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
                                <tr class="border-b">
                                    <td class="px-4 py-2">#<?php echo $row['id']; ?></td>
                                    <td class="px-4 py-2"><?php echo $row['nama_lengkap']; ?> (<?php echo $row['kelas']; ?>)</td>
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
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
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
