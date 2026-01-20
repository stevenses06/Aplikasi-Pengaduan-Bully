<?php
require_once '../config.php';

// Cek apakah user adalah siswa
if (!isSiswa()) {
    redirect('../login.php');
}

// Ambil data pengaduan siswa yang sedang login
$id_siswa = $_SESSION['user_id'];
$total_pengaduan = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE id_siswa = $id_siswa")->fetch_assoc()['total'];
$pengaduan_selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE id_siswa = $id_siswa AND status = 'selesai'")->fetch_assoc()['total'];
$pengaduan_diproses = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE id_siswa = $id_siswa AND status = 'diproses'")->fetch_assoc()['total'];
$pengaduan_menunggu = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE id_siswa = $id_siswa AND status = 'menunggu'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Dashboard Siswa</h1>
            <div class="flex items-center space-x-4">
                <span><?php echo $_SESSION['nama_lengkap']; ?> (<?php echo $_SESSION['kelas']; ?>)</span>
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
                    <li><a href="dashboard.php" class="block p-2 bg-green-100 rounded">Dashboard</a></li>
                    <li><a href="buat_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Buat Pengaduan</a></li>
                    <li><a href="riwayat_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Riwayat Pengaduan</a></li>
                    <li><a href="chat.php" class="block p-2 hover:bg-gray-100 rounded">Chat dengan Kesiswaan</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-6">Selamat Datang, <?php echo $_SESSION['nama_lengkap']; ?></h2>
                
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
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-bold mb-4">Aksi Cepat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="buat_pengaduan.php" class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-lg text-center">
                            <div class="text-3xl mb-2">📝</div>
                            <h4 class="font-bold">Buat Pengaduan Baru</h4>
                            <p class="text-sm mt-2">Laporkan kasus bullying yang Anda alami</p>
                        </a>
                        <a href="riwayat_pengaduan.php" class="bg-purple-500 hover:bg-purple-600 text-white p-6 rounded-lg text-center">
                            <div class="text-3xl mb-2">📋</div>
                            <h4 class="font-bold">Lihat Riwayat</h4>
                            <p class="text-sm mt-2">Lihat status pengaduan Anda</p>
                        </a>
                    </div>
                </div>

                <!-- Info Penting -->
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <strong>Penting:</strong> Jika Anda mengalami atau melihat kasus bullying, jangan ragu untuk melaporkannya. Laporan Anda akan ditangani secara rahasia dan profesional oleh tim kesiswaan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Recent Pengaduan -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4">Pengaduan Terbaru Saya</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Judul</th>
                                    <th class="px-4 py-2 text-left">Kategori</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent = $conn->query("SELECT * FROM pengaduan WHERE id_siswa = $id_siswa ORDER BY tanggal_pengaduan DESC LIMIT 5");
                                if ($recent->num_rows > 0):
                                    while ($row = $recent->fetch_assoc()):
                                ?>
                                <tr class="border-b">
                                    <td class="px-4 py-2">#<?php echo $row['id']; ?></td>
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
                                    <td class="px-4 py-2">
                                        <a href="detail_pengaduan.php?id=<?php echo $row['id']; ?>" class="text-blue-600 hover:text-blue-800">Detail</a>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile; 
                                else:
                                ?>
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada pengaduan. <a href="buat_pengaduan.php" class="text-blue-600 hover:text-blue-800">Buat pengaduan pertama Anda</a>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
