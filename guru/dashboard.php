<?php
require_once '../config.php';

// Cek apakah user adalah guru
if (!isGuru()) {
    redirect('../login.php');
}

// Ambil data pengaduan per kelas
$kelas_guru = $conn->query("SELECT DISTINCT kelas FROM users WHERE role = 'siswa' ORDER BY kelas");
$total_pengaduan = $conn->query("SELECT COUNT(*) as total FROM pengaduan")->fetch_assoc()['total'];
$pengaduan_selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'selesai'")->fetch_assoc()['total'];
$pengaduan_diproses = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'diproses'")->fetch_assoc()['total'];
$pengaduan_menunggu = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'menunggu'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Dashboard Guru</h1>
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
                    <li><a href="dashboard.php" class="block p-2 bg-indigo-100 rounded">Dashboard</a></li>
                    <li><a href="pengaduan_kelas.php" class="block p-2 hover:bg-gray-100 rounded">Pengaduan Per Kelas</a></li>
                    <li><a href="semua_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Semua Pengaduan</a></li>
                    <li><a href="statistik.php" class="block p-2 hover:bg-gray-100 rounded">Statistik</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-6">Dashboard Guru</h2>
                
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

                <!-- Pilih Kelas -->
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-bold mb-4">Pilih Kelas untuk Melihat Pengaduan</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                        <?php while ($kelas = $kelas_guru->fetch_assoc()): ?>
                            <?php
                            $jumlah_pengaduan = $conn->query("SELECT COUNT(*) as total FROM pengaduan p 
                                                            JOIN users u ON p.id_siswa = u.id 
                                                            WHERE u.kelas = '{$kelas['kelas']}'")->fetch_assoc()['total'];
                            $pengaduan_menunggu_kelas = $conn->query("SELECT COUNT(*) as total FROM pengaduan p 
                                                                    JOIN users u ON p.id_siswa = u.id 
                                                                    WHERE u.kelas = '{$kelas['kelas']}' AND p.status = 'menunggu'")->fetch_assoc()['total'];
                            ?>
                            <a href="pengaduan_kelas.php?kelas=<?php echo urlencode($kelas['kelas']); ?>" 
                               class="bg-white border-2 <?php echo $pengaduan_menunggu_kelas > 0 ? 'border-red-500' : 'border-gray-200'; ?> p-4 rounded-lg text-center hover:shadow-lg transition-shadow">
                                <div class="text-2xl font-bold text-indigo-600"><?php echo $kelas['kelas']; ?></div>
                                <div class="text-sm text-gray-600 mt-1"><?php echo $jumlah_pengaduan; ?> pengaduan</div>
                                <?php if ($pengaduan_menunggu_kelas > 0): ?>
                                    <div class="text-xs text-red-600 mt-1 font-semibold"><?php echo $pengaduan_menunggu_kelas; ?> menunggu</div>
                                <?php endif; ?>
                            </a>
                        <?php endwhile; ?>
                    </div>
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
                                    <th class="px-4 py-2 text-left">Kelas</th>
                                    <th class="px-4 py-2 text-left">Judul</th>
                                    <th class="px-4 py-2 text-left">Kategori</th>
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
                                                      LIMIT 10");
                                while ($row = $recent->fetch_assoc()):
                                ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2">#<?php echo $row['id']; ?></td>
                                    <td class="px-4 py-2"><?php echo $row['nama_lengkap']; ?></td>
                                    <td class="px-4 py-2"><?php echo $row['kelas']; ?></td>
                                    <td class="px-4 py-2"><?php echo $row['judul']; ?></td>
                                    <td class="px-4 py-2"><?php echo str_replace('_', ' ', $row['kategori']); ?></td>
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

                <!-- Info untuk Guru -->
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mt-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Peran Guru:</strong> Anda dapat memantau pengaduan siswa di kelas masing-masing dan memberikan dukungan awal sebelum ditangani oleh tim kesiswaan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
