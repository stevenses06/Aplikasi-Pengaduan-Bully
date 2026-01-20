<?php
require_once '../config.php';

// Cek apakah user adalah siswa
if (!isSiswa()) {
    redirect('../login.php');
}

$id_siswa = $_SESSION['user_id'];

// Ambil data pengaduan siswa
$pengaduan = $conn->query("SELECT * FROM pengaduan WHERE id_siswa = $id_siswa ORDER BY tanggal_pengaduan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengaduan - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Riwayat Pengaduan</h1>
            <div class="flex items-center space-x-4">
                <span><?php echo $_SESSION['nama_lengkap']; ?> (<?php echo $_SESSION['kelas']; ?>)</span>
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
                    <li><a href="buat_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Buat Pengaduan</a></li>
                    <li><a href="riwayat_pengaduan.php" class="block p-2 bg-green-100 rounded">Riwayat Pengaduan</a></li>
                    <li><a href="chat.php" class="block p-2 hover:bg-gray-100 rounded">Chat dengan Kesiswaan</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Riwayat Pengaduan Saya</h2>
                    <a href="buat_pengaduan.php" class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">
                        + Buat Pengaduan Baru
                    </a>
                </div>

                <!-- Statistics -->
                <?php
                $total = $pengaduan->num_rows;
                $selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE id_siswa = $id_siswa AND status = 'selesai'")->fetch_assoc()['total'];
                $diproses = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE id_siswa = $id_siswa AND status = 'diproses'")->fetch_assoc()['total'];
                $menunggu = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE id_siswa = $id_siswa AND status = 'menunggu'")->fetch_assoc()['total'];
                ?>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Total Pengaduan</h3>
                        <p class="text-2xl font-bold text-blue-600"><?php echo $total; ?></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Selesai</h3>
                        <p class="text-2xl font-bold text-green-600"><?php echo $selesai; ?></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Diproses</h3>
                        <p class="text-2xl font-bold text-yellow-600"><?php echo $diproses; ?></p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Menunggu</h3>
                        <p class="text-2xl font-bold text-red-600"><?php echo $menunggu; ?></p>
                    </div>
                </div>

                <!-- Filter -->
                <div class="bg-white p-4 rounded-lg shadow mb-6">
                    <div class="flex gap-4 items-center">
                        <label class="font-semibold">Filter Status:</label>
                        <button onclick="filterPengaduan('all')" class="filter-btn px-3 py-1 rounded bg-gray-200 hover:bg-gray-300">Semua</button>
                        <button onclick="filterPengaduan('menunggu')" class="filter-btn px-3 py-1 rounded bg-red-100 hover:bg-red-200 text-red-800">Menunggu</button>
                        <button onclick="filterPengaduan('diproses')" class="filter-btn px-3 py-1 rounded bg-yellow-100 hover:bg-yellow-200 text-yellow-800">Diproses</button>
                        <button onclick="filterPengaduan('selesai')" class="filter-btn px-3 py-1 rounded bg-green-100 hover:bg-green-200 text-green-800">Selesai</button>
                    </div>
                </div>

                <!-- Tabel Riwayat -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4">Daftar Pengaduan</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto" id="pengaduanTable">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Judul</th>
                                    <th class="px-4 py-2 text-left">Kategori</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Tanggal Pengaduan</th>
                                    <th class="px-4 py-2 text-left">Tanggal Selesai</th>
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($pengaduan->num_rows > 0): ?>
                                    <?php 
                                    // Reset pointer to beginning
                                    $pengaduan->data_seek(0);
                                    while ($row = $pengaduan->fetch_assoc()): 
                                    ?>
                                        <tr class="border-b hover:bg-gray-50" data-status="<?php echo $row['status']; ?>">
                                            <td class="px-4 py-2">#<?php echo $row['id']; ?></td>
                                            <td class="px-4 py-2 font-medium"><?php echo $row['judul']; ?></td>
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
                                                <?php echo $row['tanggal_selesai'] ? formatDate($row['tanggal_selesai']) : '-'; ?>
                                            </td>
                                            <td class="px-4 py-2">
                                                <div class="flex gap-2">
                                                    <button onclick="showDetail(<?php echo $row['id']; ?>)" 
                                                            class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                        Detail
                                                    </button>
                                                    <?php if ($row['status'] == 'diproses' || $row['status'] == 'menunggu'): ?>
                                                        <a href="chat.php?id=<?php echo $row['id']; ?>" 
                                                           class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                                            Chat
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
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

    <!-- Modal Detail -->
    <div id="detailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Detail Pengaduan</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div id="modalContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterPengaduan(status) {
            const rows = document.querySelectorAll('#pengaduanTable tbody tr');
            
            rows.forEach(row => {
                if (status === 'all') {
                    row.style.display = '';
                } else {
                    const rowStatus = row.getAttribute('data-status');
                    row.style.display = rowStatus === status ? '' : 'none';
                }
            });

            // Update button styles
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-gray-600', 'text-white');
            });
            event.target.classList.add('bg-gray-600', 'text-white');
        }

        function showDetail(id) {
            fetch(`detail_pengaduan.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = data;
                    document.getElementById('detailModal').classList.remove('hidden');
                });
        }

        function closeModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
