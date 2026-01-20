<?php
require_once '../config.php';

// Cek apakah user adalah admin
if (!isAdmin()) {
    redirect('../login.php');
}

// Proses tambah user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $username = cleanInput($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_lengkap = cleanInput($_POST['nama_lengkap']);
    $email = cleanInput($_POST['email']);
    $role = cleanInput($_POST['role']);
    $kelas = isset($_POST['kelas']) ? cleanInput($_POST['kelas']) : null;
    $nip = isset($_POST['nip']) ? cleanInput($_POST['nip']) : null;
    
    $sql = "INSERT INTO users (username, password, nama_lengkap, email, role, kelas, nip) 
            VALUES ('$username', '$password', '$nama_lengkap', '$email', '$role', " . 
            ($kelas ? "'$kelas'" : "NULL") . ", " . ($nip ? "'$nip'" : "NULL") . ")";
    
    if ($conn->query($sql) === TRUE) {
        $success = "User berhasil ditambahkan!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Proses edit user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = (int)$_POST['id'];
    $username = cleanInput($_POST['username']);
    $nama_lengkap = cleanInput($_POST['nama_lengkap']);
    $email = cleanInput($_POST['email']);
    $role = cleanInput($_POST['role']);
    $kelas = isset($_POST['kelas']) ? cleanInput($_POST['kelas']) : null;
    $nip = isset($_POST['nip']) ? cleanInput($_POST['nip']) : null;
    
    $sql = "UPDATE users SET username = '$username', nama_lengkap = '$nama_lengkap', 
            email = '$email', role = '$role', kelas = " . ($kelas ? "'$kelas'" : "NULL") . 
            ", nip = " . ($nip ? "'$nip'" : "NULL") . " WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $success = "User berhasil diupdate!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Proses hapus user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Cegah hapus admin pertama
    if ($id != 1) {
        $sql = "DELETE FROM users WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            $success = "User berhasil dihapus!";
        } else {
            $error = "Error: " . $conn->error;
        }
    } else {
        $error = "Admin pertama tidak dapat dihapus!";
    }
}

// Ambil data users
$users = $conn->query("SELECT * FROM users ORDER BY role, nama_lengkap");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Kelola User</h1>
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
                    <li><a href="kelola_user.php" class="block p-2 bg-blue-100 rounded">Kelola User</a></li>
                    <li><a href="laporan.php" class="block p-2 hover:bg-gray-100 rounded">Laporan</a></li>
                    <li><a href="semua_pengaduan.php" class="block p-2 hover:bg-gray-100 rounded">Semua Pengaduan</a></li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Kelola User</h2>
                    <button onclick="openAddModal()" class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">
                        + Tambah User
                    </button>
                </div>

                <!-- Messages -->
                <?php if (isset($success)): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- Users Table -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4">Daftar User</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Username</th>
                                    <th class="px-4 py-2 text-left">Nama Lengkap</th>
                                    <th class="px-4 py-2 text-left">Email</th>
                                    <th class="px-4 py-2 text-left">Role</th>
                                    <th class="px-4 py-2 text-left">Kelas/NIP</th>
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($user = $users->fetch_assoc()): ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-2"><?php echo $user['id']; ?></td>
                                        <td class="px-4 py-2"><?php echo $user['username']; ?></td>
                                        <td class="px-4 py-2"><?php echo $user['nama_lengkap']; ?></td>
                                        <td class="px-4 py-2"><?php echo $user['email']; ?></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 text-xs rounded-full 
                                                <?php 
                                                if ($user['role'] == 'admin') echo 'bg-purple-100 text-purple-800';
                                                elseif ($user['role'] == 'guru') echo 'bg-indigo-100 text-indigo-800';
                                                elseif ($user['role'] == 'siswa') echo 'bg-green-100 text-green-800';
                                                else echo 'bg-yellow-100 text-yellow-800';
                                                ?>">
                                                <?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">
                                            <?php 
                                            if ($user['role'] == 'siswa') echo $user['kelas'];
                                            elseif ($user['role'] == 'guru' || $user['role'] == 'kesiswaan') echo $user['nip'];
                                            else echo '-';
                                            ?>
                                        </td>
                                        <td class="px-4 py-2">
                                            <div class="flex gap-2">
                                                <button onclick="openEditModal(<?php echo $user['id']; ?>)" 
                                                        class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                    Edit
                                                </button>
                                                <?php if ($user['id'] != 1): ?>
                                                    <button onclick="confirmDelete(<?php echo $user['id']; ?>)" 
                                                            class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                                        Hapus
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div id="addModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Tambah User Baru</h3>
                    <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input type="text" name="username" required class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <input type="password" name="password" required class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" required class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" required class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <select name="role" required class="w-full border rounded px-3 py-2" onchange="toggleFields(this.value)">
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                                <option value="kesiswaan">Kesiswaan</option>
                            </select>
                        </div>
                        <div id="kelasField" style="display:none;">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                            <input type="text" name="kelas" class="w-full border rounded px-3 py-2" placeholder="Contoh: X-1">
                        </div>
                        <div id="nipField" style="display:none;">
                            <label class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                            <input type="text" name="nip" class="w-full border rounded px-3 py-2" placeholder="Contoh: 198001012005011001">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 mt-6">
                        <button type="button" onclick="closeModal('addModal')" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded">
                            Batal
                        </button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        function toggleFields(role) {
            const kelasField = document.getElementById('kelasField');
            const nipField = document.getElementById('nipField');
            
            if (role === 'siswa') {
                kelasField.style.display = 'block';
                nipField.style.display = 'none';
            } else if (role === 'guru' || role === 'kesiswaan') {
                kelasField.style.display = 'none';
                nipField.style.display = 'block';
            } else {
                kelasField.style.display = 'none';
                nipField.style.display = 'none';
            }
        }

        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                window.location.href = 'kelola_user.php?delete=' + id;
            }
        }

        function openEditModal(id) {
            alert('Fitur edit akan segera tersedia');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modals = document.querySelectorAll('[id$="Modal"]');
            modals.forEach(modal => {
                if (event.target == modal) {
                    modal.classList.add('hidden');
                }
            });
        }
    </script>
</body>
</html>
