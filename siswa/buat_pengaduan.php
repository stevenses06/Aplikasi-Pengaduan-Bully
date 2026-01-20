<?php
require_once '../config.php';

// Cek apakah user adalah siswa
if (!isSiswa()) {
    redirect('../login.php');
}

// Proses pengaduan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_siswa = $_SESSION['user_id'];
    $judul = cleanInput($_POST['judul']);
    $deskripsi = cleanInput($_POST['deskripsi']);
    $kategori = cleanInput($_POST['kategori']);
    
    $sql = "INSERT INTO pengaduan (id_siswa, judul, deskripsi, kategori) 
            VALUES ('$id_siswa', '$judul', '$deskripsi', '$kategori')";
    
    if ($conn->query($sql) === TRUE) {
        $success = "Pengaduan berhasil dikirim! Tim kesiswaan akan segera menindaklanjuti.";
    } else {
        $error = "Terjadi kesalahan: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Buat Pengaduan Baru</h1>
            <div class="flex items-center space-x-4">
                <span><?php echo $_SESSION['nama_lengkap']; ?> (<?php echo $_SESSION['kelas']; ?>)</span>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-700 px-4 py-2 rounded text-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <div class="max-w-2xl mx-auto">
            <!-- Success/Error Messages -->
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

            <!-- Form Pengaduan -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-2xl font-bold mb-6">Form Pengaduan Bullying</h2>
                
                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="judul">
                            Judul Pengaduan <span class="text-red-500">*</span>
                        </label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                               id="judul" type="text" name="judul" required placeholder="Contoh: Bullying verbal di kelas">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="kategori">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                id="kategori" name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="bullying_fisik">Bullying Fisik</option>
                            <option value="bullying_verbal">Bullying Verbal</option>
                            <option value="bullying_sosial">Bullying Sosial</option>
                            <option value="cyberbullying">Cyberbullying</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="deskripsi">
                            Deskripsi Kejadian <span class="text-red-500">*</span>
                        </label>
                        <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" 
                                  id="deskripsi" name="deskripsi" rows="8" required 
                                  placeholder="Jelaskan secara detail kejadian yang Anda alami atau lihat. Mention: kapan, dimana, siapa yang terlibat, dan bagaimana kejadiannya..."></textarea>
                        <p class="text-sm text-gray-600 mt-1">Minimal 20 karakter</p>
                    </div>

                    <div class="mb-6">
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        <strong>Penting:</strong> Pengaduan Anda akan ditangani secara rahasia dan profesional. Identitas Anda akan dilindungi.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="dashboard.php" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Batal
                        </a>
                        <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" 
                                type="submit">
                            Kirim Pengaduan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Bantuan -->
            <div class="bg-white p-6 rounded-lg shadow mt-6">
                <h3 class="text-lg font-bold mb-4">Butuh Bantuan?</h3>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <span class="text-2xl mr-3">📞</span>
                        <div>
                            <h4 class="font-semibold">Hotline Anti Bullying</h4>
                            <p class="text-sm text-gray-600">Hubungi tim kesiswaan di ext. 123</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-2xl mr-3">📧</span>
                        <div>
                            <h4 class="font-semibold">Email</h4>
                            <p class="text-sm text-gray-600">kesiswaan@sekolah.sch.id</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-2xl mr-3">📍</span>
                        <div>
                            <h4 class="font-semibold">Ruangan Kesiswaan</h4>
                            <p class="text-sm text-gray-600">Lantai 2, Ruang 201</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
