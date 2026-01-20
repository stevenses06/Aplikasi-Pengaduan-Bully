<?php
require_once '../config.php';

// Cek apakah user adalah admin
if (!isAdmin()) {
    redirect('../login.php');
}

// Ambil filter
$status_filter = isset($_GET['status']) ? cleanInput($_GET['status']) : '';
$kategori_filter = isset($_GET['kategori']) ? cleanInput($_GET['kategori']) : '';
$kelas_filter = isset($_GET['kelas']) ? cleanInput($_GET['kelas']) : '';

// Build query
$where_conditions = [];
if ($status_filter) $where_conditions[] = "p.status = '$status_filter'";
if ($kategori_filter) $where_conditions[] = "p.kategori = '$kategori_filter'";
if ($kelas_filter) $where_conditions[] = "u.kelas = '$kelas_filter'";

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$sql = "SELECT p.*, u.nama_lengkap, u.kelas 
        FROM pengaduan p 
        JOIN users u ON p.id_siswa = u.id 
        $where_clause 
        ORDER BY p.tanggal_pengaduan DESC";

$pengaduan = $conn->query($sql);

// Ambil data untuk filter
$kategori_list = $conn->query("SELECT DISTINCT kategori FROM pengaduan ORDER BY kategori");
$kelas_list = $conn->query("SELECT DISTINCT kelas FROM users WHERE role = 'siswa' ORDER BY kelas");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Pengaduan - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Semua Pengaduan</h1>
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
                    <li><a href="kelola_user.php" class="block p-2 hover:bg-gray-100 rounded">Kelola User</a></li>
                    <li><a href="laporan.php" class="block p-2 hover:bg-gray-100 rounded">Laporan</a></li>
                    <li><a href="semua_pengaduan.php" class="block p-2 bg-blue-100 rounded">Semua Pengaduan</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-6">Semua Pengaduan</h2>
                
                <!-- Filter -->
                <div class="bg-white p-4 rounded-lg shadow mb-6">
                    <form method="GET" action="" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full border rounded px-3 py-2">
                                <option value="">Semua Status</option>
                                <option value="menunggu" <?php echo $status_filter == 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="diproses" <?php echo $status_filter == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                <option value="selesai" <?php echo $status_filter == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select name="kategori" class="w-full border rounded px-3 py-2">
                                <option value="">Semua Kategori</option>
                                <?php while ($kategori = $kategori_list->fetch_assoc()): ?>
                                    <option value="<?php echo $kategori['kategori']; ?>" 
                                            <?php echo $kategori_filter == $kategori['kategori'] ? 'selected' : ''; ?>>
                                        <?php echo str_replace('_', ' ', $kategori['kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                            <select name="kelas" class="w-full border rounded px-3 py-2">
                                <option value="">Semua Kelas</option>
                                <?php while ($kelas = $kelas_list->fetch_assoc()): ?>
                                    <option value="<?php echo $kelas['kelas']; ?>" 
                                            <?php echo $kelas_filter == $kelas['kelas'] ? 'selected' : ''; ?>>
                                        <?php echo $kelas['kelas']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded w-full">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Statistics -->
                <?php
                $total = $pengaduan->num_rows;
                $selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan p JOIN users u ON p.id_siswa = u.id WHERE p.status = 'selesai' " . ($kelas_filter ? "AND u.kelas = '$kelas_filter'" : ""))->fetch_assoc()['total'];
                $diproses = $conn->query("SELECT COUNT(*) as total FROM pengaduan p JOIN users u ON p.id_siswa = u.id WHERE p.status = 'diproses' " . ($kelas_filter ? "AND u.kelas = '$kelas_filter'" : ""))->fetch_assoc()['total'];
                $menunggu = $conn->query("SELECT COUNT(*) as total FROM pengaduan p JOIN users u ON p.id_siswa = u.id WHERE p.status = 'menunggu' " . ($kelas_filter ? "AND u.kelas = '$kelas_filter'" : ""))->fetch_assoc()['total'];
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

                <!-- Export Buttons -->
                <div class="bg-white p-4 rounded-lg shadow mb-6">
                    <div class="flex gap-4">
                        <button onclick="exportToCSV('pengaduanTable', 'pengaduan.csv')" class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">
                            📊 Export CSV
                        </button>
                        <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            🖨️ Cetak
                        </button>
                    </div>
                </div>

                <!-- Pengaduan Table -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4">Daftar Pengaduan</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto" id="pengaduanTable">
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
                                                <div class="flex gap-2">
                                                    <button onclick="showDetail(<?php echo $row['id']; ?>)" 
                                                            class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                        Detail
                                                    </button>
                                                    <button onclick="updateStatus(<?php echo $row['id']; ?>)" 
                                                            class="bg-yellow-500 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm">
                                                        Update Status
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                            Tidak ada pengaduan yang ditemukan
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

    <!-- Detail Modal -->
    <div id="detailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Detail Pengaduan</h3>
                    <button onclick="closeModal('detailModal')" class="text-gray-400 hover:text-gray-600">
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

    <!-- Status Update Modal -->
    <div id="statusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Update Status Pengaduan</h3>
                    <button onclick="closeModal('statusModal')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form id="statusForm" method="POST" action="update_status.php">
                    <input type="hidden" name="id" id="statusId">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="statusSelect" class="w-full border rounded px-3 py-2" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeModal('statusModal')" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded">
                            Batal
                        </button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../assets/script.js"></script>
    <script>
        function showDetail(id) {
            fetch(`detail_pengaduan.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = data;
                    openModal('detailModal');
                });
        }

        function updateStatus(id) {
            document.getElementById('statusId').value = id;
            openModal('statusModal');
        }

        function exportToCSV(tableId, filename) {
            const table = document.getElementById(tableId);
            const rows = table.querySelectorAll('tr');
            let csv = [];
            
            rows.forEach(row => {
                const cols = row.querySelectorAll('td, th');
                const rowData = Array.from(cols).map(col => 
                    `"${col.textContent.trim().replace(/"/g, '""')}"`
                );
                csv.push(rowData.join(','));
            });
            
            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }

        // Handle status form submission
        document.getElementById('statusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('update_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('Status berhasil diupdate!', 'success');
                    closeModal('statusModal');
                    location.reload();
                } else {
                    showAlert('Gagal mengupdate status!', 'error');
                }
            })
            .catch(error => {
                showAlert('Terjadi kesalahan!', 'error');
            });
        });
    </script>
</body>
</html>
