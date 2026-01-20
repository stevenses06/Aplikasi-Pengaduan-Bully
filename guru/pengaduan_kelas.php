<?php
require_once '../config.php';

// Cek apakah user adalah guru
if (!isGuru()) {
    redirect('../login.php');
}

$kelas_filter = isset($_GET['kelas']) ? cleanInput($_GET['kelas']) : '';

// Ambil data pengaduan berdasarkan kelas
$where_kelas = $kelas_filter ? "AND u.kelas = '$kelas_filter'" : "";
$sql = "SELECT p.*, u.nama_lengkap, u.kelas 
        FROM pengaduan p 
        JOIN users u ON p.id_siswa = u.id 
        WHERE 1=1 $where_kelas 
        ORDER BY p.tanggal_pengaduan DESC";

$pengaduan = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Per Kelas - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Pengaduan Per Kelas</h1>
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
                    <li><a href="pengaduan_kelas.php" class="block p-2 bg-indigo-100 rounded">Pengaduan Per Kelas</a></li>
                    <li><a href="semua_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Semua Pengaduan</a></li>
                    <li><a href="statistik.php" class="block p-2 hover:bg-gray-100 rounded">Statistik</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">
                        Pengaduan <?php echo $kelas_filter ? "Kelas $kelas_filter" : "Semua Kelas"; ?>
                    </h2>
                    <a href="dashboard.php" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        Kembali ke Dashboard
                    </a>
                </div>

                <!-- Filter Kelas -->
                <div class="bg-white p-4 rounded-lg shadow mb-6">
                    <form method="GET" action="">
                        <div class="flex items-center gap-4">
                            <label class="font-semibold">Filter Kelas:</label>
                            <select name="kelas" class="border rounded px-3 py-2" onchange="this.form.submit()">
                                <option value="">Semua Kelas</option>
                                <?php
                                $kelas_list = $conn->query("SELECT DISTINCT kelas FROM users WHERE role = 'siswa' ORDER BY kelas");
                                while ($kelas = $kelas_list->fetch_assoc()):
                                ?>
                                    <option value="<?php echo $kelas['kelas']; ?>" 
                                            <?php echo $kelas_filter == $kelas['kelas'] ? 'selected' : ''; ?>>
                                        <?php echo $kelas['kelas']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </form>
                </div>

                <!-- Statistik -->
                <?php
                $total = $conn->query("SELECT COUNT(*) as total FROM pengaduan p JOIN users u ON p.id_siswa = u.id WHERE 1=1 $where_kelas")->fetch_assoc()['total'];
                $selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan p JOIN users u ON p.id_siswa = u.id WHERE p.status = 'selesai' $where_kelas")->fetch_assoc()['total'];
                $diproses = $conn->query("SELECT COUNT(*) as total FROM pengaduan p JOIN users u ON p.id_siswa = u.id WHERE p.status = 'diproses' $where_kelas")->fetch_assoc()['total'];
                $menunggu = $conn->query("SELECT COUNT(*) as total FROM pengaduan p JOIN users u ON p.id_siswa = u.id WHERE p.status = 'menunggu' $where_kelas")->fetch_assoc()['total'];
                ?>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white p-4 rounded-lg shadow">
                        <h3 class="text-sm font-medium text-gray-500">Total</h3>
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

                <!-- Tabel Pengaduan -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4">Daftar Pengaduan</h3>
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
                                <?php if ($pengaduan->num_rows > 0): ?>
                                    <?php while ($row = $pengaduan->fetch_assoc()): ?>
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
                                                <button onclick="showDetail(<?php echo $row['id']; ?>)" 
                                                        class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                    Detail
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                            Tidak ada pengaduan <?php echo $kelas_filter ? "di kelas $kelas_filter" : ""; ?>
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
