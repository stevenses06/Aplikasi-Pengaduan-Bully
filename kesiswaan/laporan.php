<?php
require_once '../config.php';

// Cek apakah user adalah kesiswaan
if (!isKesiswaan()) {
    redirect('../login.php');
}

// Ambil parameter filter
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

// Generate list tahun
$tahun_list = [];
$current_year = date('Y');
for ($i = $current_year - 2; $i <= $current_year + 2; $i++) {
    $tahun_list[] = $i;
}

// Ambil data statistik per bulan
$statistik_bulanan = [];
for ($m = 1; $m <= 12; $m++) {
    $total = $conn->query("SELECT COUNT(*) as total FROM pengaduan 
                          WHERE MONTH(tanggal_pengaduan) = $m AND YEAR(tanggal_pengaduan) = $tahun")->fetch_assoc()['total'];
    $selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan 
                            WHERE MONTH(tanggal_pengaduan) = $m AND YEAR(tanggal_pengaduan) = $tahun AND status = 'selesai'")->fetch_assoc()['total'];
    $statistik_bulanan[$m] = ['total' => $total, 'selesai' => $selesai];
}

// Ambil data untuk bulan dan tahun yang dipilih
$total_pengaduan_bulan = $conn->query("SELECT COUNT(*) as total FROM pengaduan 
                                      WHERE MONTH(tanggal_pengaduan) = $bulan AND YEAR(tanggal_pengaduan) = $tahun")->fetch_assoc()['total'];

$pengaduan_selesai_bulan = $conn->query("SELECT COUNT(*) as total FROM pengaduan 
                                        WHERE MONTH(tanggal_pengaduan) = $bulan AND YEAR(tanggal_pengaduan) = $tahun AND status = 'selesai'")->fetch_assoc()['total'];

$pengaduan_diproses_bulan = $conn->query("SELECT COUNT(*) as total FROM pengaduan 
                                         WHERE MONTH(tanggal_pengaduan) = $bulan AND YEAR(tanggal_pengaduan) = $tahun AND status = 'diproses'")->fetch_assoc()['total'];

$pengaduan_menunggu_bulan = $conn->query("SELECT COUNT(*) as total FROM pengaduan 
                                         WHERE MONTH(tanggal_pengaduan) = $bulan AND YEAR(tanggal_pengaduan) = $tahun AND status = 'menunggu'")->fetch_assoc()['total'];

// Statistik per kategori
$kategori_stats = $conn->query("SELECT kategori, COUNT(*) as total 
                               FROM pengaduan 
                               WHERE MONTH(tanggal_pengaduan) = $bulan AND YEAR(tanggal_pengaduan) = $tahun 
                               GROUP BY kategori 
                               ORDER BY total DESC");

// Statistik per kelas
$kelas_stats = $conn->query("SELECT u.kelas, COUNT(*) as total 
                            FROM pengaduan p 
                            JOIN users u ON p.id_siswa = u.id 
                            WHERE MONTH(p.tanggal_pengaduan) = $bulan AND YEAR(p.tanggal_pengaduan) = $tahun 
                            GROUP BY u.kelas 
                            ORDER BY total DESC");

// Detail pengaduan bulan ini
$detail_pengaduan = $conn->query("SELECT p.*, u.nama_lengkap, u.kelas 
                                 FROM pengaduan p 
                                 JOIN users u ON p.id_siswa = u.id 
                                 WHERE MONTH(p.tanggal_pengaduan) = $bulan AND YEAR(p.tanggal_pengaduan) = $tahun 
                                 ORDER BY p.tanggal_pengaduan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-purple-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Laporan Pengaduan</h1>
            <div class="flex items-center space-x-4">
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-700 px-4 py-2 rounded text-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <div class="flex gap-4">
            <!-- Sidebar -->
            <div class="w-64 bg-white rounded-lg shadow p-4">
                <h3 class="font-bold mb-4">Menu</h3>
                <ul class="space-y-2">
                    <li><a href="dashboard.php" class="block p-2 hover:bg-gray-100 rounded">Dashboard</a></li>
                    <li><a href="kelola_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Kelola Pengaduan</a></li>
                    <li><a href="chat.php" class="block p-2 hover:bg-gray-100 rounded">Chat dengan Siswa</a></li>
                    <li><a href="laporan.php" class="block p-2 bg-purple-100 rounded">Laporan</a></li>
                    <li><a href="statistik.php" class="block p-2 hover:bg-gray-100 rounded">Statistik</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-6">Laporan Pengaduan Bulanan</h2>
                
                <!-- Filter -->
                <div class="bg-white p-4 rounded-lg shadow mb-6">
                    <form method="GET" action="" class="flex gap-4 items-center">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                            <select name="bulan" class="border rounded px-3 py-2">
                                <?php
                                $nama_bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                             'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                for ($i = 1; $i <= 12; $i++):
                                ?>
                                    <option value="<?php echo $i; ?>" <?php echo $bulan == $i ? 'selected' : ''; ?>>
                                        <?php echo $nama_bulan[$i]; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                            <select name="tahun" class="border rounded px-3 py-2">
                                <?php foreach ($tahun_list as $t): ?>
                                    <option value="<?php echo $t; ?>" <?php echo $tahun == $t ? 'selected' : ''; ?>>
                                        <?php echo $t; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="pt-6">
                            <button type="submit" class="bg-purple-500 hover:bg-purple-700 text-white px-4 py-2 rounded">
                                Tampilkan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Total Pengaduan</h3>
                        <p class="text-3xl font-bold text-blue-600"><?php echo $total_pengaduan_bulan; ?></p>
                        <p class="text-xs text-gray-600 mt-1"><?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?></p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Selesai</h3>
                        <p class="text-3xl font-bold text-green-600"><?php echo $pengaduan_selesai_bulan; ?></p>
                        <p class="text-xs text-gray-600 mt-1">
                            <?php echo $total_pengaduan_bulan > 0 ? round(($pengaduan_selesai_bulan / $total_pengaduan_bulan) * 100, 1) : 0; ?>% dari total
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Diproses</h3>
                        <p class="text-3xl font-bold text-yellow-600"><?php echo $pengaduan_diproses_bulan; ?></p>
                        <p class="text-xs text-gray-600 mt-1">
                            <?php echo $total_pengaduan_bulan > 0 ? round(($pengaduan_diproses_bulan / $total_pengaduan_bulan) * 100, 1) : 0; ?>% dari total
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Menunggu</h3>
                        <p class="text-3xl font-bold text-red-600"><?php echo $pengaduan_menunggu_bulan; ?></p>
                        <p class="text-xs text-gray-600 mt-1">
                            <?php echo $total_pengaduan_bulan > 0 ? round(($pengaduan_menunggu_bulan / $total_pengaduan_bulan) * 100, 1) : 0; ?>% dari total
                        </p>
                    </div>
                </div>

                <!-- Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-bold mb-4">Trend Pengaduan Tahun <?php echo $tahun; ?></h3>
                        <canvas id="trendChart" width="400" height="200"></canvas>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-bold mb-4">Status Pengaduan <?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?></h3>
                        <canvas id="statusChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Statistics Tables -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-bold mb-4">Pengaduan per Kategori</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-4 py-2 text-left">Kategori</th>
                                        <th class="px-4 py-2 text-left">Jumlah</th>
                                        <th class="px-4 py-2 text-left">Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($kategori_stats->num_rows > 0): ?>
                                        <?php while ($row = $kategori_stats->fetch_assoc()): ?>
                                            <tr class="border-b">
                                                <td class="px-4 py-2"><?php echo str_replace('_', ' ', $row['kategori']); ?></td>
                                                <td class="px-4 py-2"><?php echo $row['total']; ?></td>
                                                <td class="px-4 py-2">
                                                    <?php echo $total_pengaduan_bulan > 0 ? round(($row['total'] / $total_pengaduan_bulan) * 100, 1) : 0; ?>%
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">Tidak ada data</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-bold mb-4">Pengaduan per Kelas</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-4 py-2 text-left">Kelas</th>
                                        <th class="px-4 py-2 text-left">Jumlah</th>
                                        <th class="px-4 py-2 text-left">Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($kelas_stats->num_rows > 0): ?>
                                        <?php while ($row = $kelas_stats->fetch_assoc()): ?>
                                            <tr class="border-b">
                                                <td class="px-4 py-2"><?php echo $row['kelas']; ?></td>
                                                <td class="px-4 py-2"><?php echo $row['total']; ?></td>
                                                <td class="px-4 py-2">
                                                    <?php echo $total_pengaduan_bulan > 0 ? round(($row['total'] / $total_pengaduan_bulan) * 100, 1) : 0; ?>%
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">Tidak ada data</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Export Buttons -->
                <div class="bg-white p-4 rounded-lg shadow mb-6">
                    <h3 class="text-lg font-bold mb-4">Export Laporan</h3>
                    <div class="flex gap-4">
                        <button onclick="exportPDF()" class="bg-red-500 hover:bg-red-700 text-white px-4 py-2 rounded">
                            📄 Export PDF
                        </button>
                        <button onclick="exportExcel()" class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">
                            📊 Export Excel
                        </button>
                        <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            🖨️ Cetak
                        </button>
                    </div>
                </div>

                <!-- Detail Pengaduan -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4">Detail Pengaduan <?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?></h3>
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
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($detail_pengaduan->num_rows > 0): ?>
                                    <?php while ($row = $detail_pengaduan->fetch_assoc()): ?>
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
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                            Tidak ada pengaduan pada bulan <?php echo $nama_bulan[$bulan]; ?> <?php echo $tahun; ?>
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

    <script>
        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        const trendChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Total Pengaduan',
                    data: [<?php echo implode(',', array_column($statistik_bulanan, 'total')); ?>],
                    borderColor: 'rgb(147, 51, 234)',
                    backgroundColor: 'rgba(147, 51, 234, 0.1)',
                    tension: 0.1
                }, {
                    label: 'Selesai',
                    data: [<?php echo implode(',', array_column($statistik_bulanan, 'selesai')); ?>],
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.1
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

        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Diproses', 'Menunggu'],
                datasets: [{
                    data: [<?php echo $pengaduan_selesai_bulan; ?>, <?php echo $pengaduan_diproses_bulan; ?>, <?php echo $pengaduan_menunggu_bulan; ?>],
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

        // Export functions (placeholder)
        function exportPDF() {
            alert('Fitur export PDF akan segera tersedia');
        }

        function exportExcel() {
            alert('Fitur export Excel akan segera tersedia');
        }
    </script>
</body>
</html>
