<?php
require_once '../config.php';

// Cek apakah user adalah siswa
if (!isSiswa()) {
    redirect('../login.php');
}

$id_siswa = $_SESSION['user_id'];
$id_pengaduan = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil daftar pengaduan siswa
$pengaduan_list = $conn->query("SELECT * FROM pengaduan WHERE id_siswa = $id_siswa ORDER BY tanggal_pengaduan DESC");

// Ambil detail pengaduan jika ada ID
$pengaduan_detail = null;
$chat_messages = [];
if ($id_pengaduan > 0) {
    $result = $conn->query("SELECT * FROM pengaduan WHERE id = $id_pengaduan AND id_siswa = $id_siswa");
    if ($result->num_rows > 0) {
        $pengaduan_detail = $result->fetch_assoc();
        
        // Ambil chat messages
        $chat_result = $conn->query("SELECT c.*, u.nama_lengkap, u.role as role_pengirim
                                    FROM chat c 
                                    JOIN users u ON c.id_pengirim = u.id 
                                    WHERE c.id_pengaduan = $id_pengaduan 
                                    ORDER BY c.timestamp ASC");
        while ($row = $chat_result->fetch_assoc()) {
            $chat_messages[] = $row;
        }
        
        // Tandai pesan sebagai dibaca
        $conn->query("UPDATE chat SET dibaca = 1 WHERE id_pengaduan = $id_pengaduan AND id_penerima = $id_siswa");
    }
}

// Proses kirim chat
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $id_pengaduan > 0) {
    $pesan = cleanInput($_POST['pesan']);
    
    // Cari user kesiswaan
    $kesiswaan_result = $conn->query("SELECT id FROM users WHERE role = 'kesiswaan' LIMIT 1");
    $kesiswaan = $kesiswaan_result->fetch_assoc();
    $id_kesiswaan = $kesiswaan['id'];
    
    $sql = "INSERT INTO chat (id_pengaduan, id_pengirim, id_penerima, pesan) 
            VALUES ($id_pengaduan, $id_siswa, $id_kesiswaan, '$pesan')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: chat.php?id=$id_pengaduan");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat dengan Kesiswaan - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Chat dengan Kesiswaan</h1>
            <div class="flex items-center space-x-4">
                <span><?php echo $_SESSION['nama_lengkap']; ?> (<?php echo $_SESSION['kelas']; ?>)</span>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-700 px-4 py-2 rounded text-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <div class="flex gap-4">
            <!-- Sidebar - Daftar Pengaduan -->
            <div class="w-80 bg-white rounded-lg shadow p-4">
                <h3 class="font-bold mb-4">Pengaduan Saya</h3>
                <div class="space-y-2 max-h-96 overflow-y-auto">
                    <?php while ($pengaduan = $pengaduan_list->fetch_assoc()): ?>
                        <?php
                        // Hitung unread messages
                        $unread = $conn->query("SELECT COUNT(*) as total FROM chat 
                                              WHERE id_pengaduan = {$pengaduan['id']} 
                                              AND id_penerima = $id_siswa 
                                              AND dibaca = 0")->fetch_assoc()['total'];
                        ?>
                        <a href="chat.php?id=<?php echo $pengaduan['id']; ?>" 
                           class="block p-3 rounded-lg border <?php echo $id_pengaduan == $pengaduan['id'] ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:bg-gray-50'; ?>">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="font-semibold text-sm">#<?php echo $pengaduan['id']; ?> - <?php echo $pengaduan['judul']; ?></div>
                                    <div class="text-xs text-gray-600 mt-1"><?php echo str_replace('_', ' ', $pengaduan['kategori']); ?></div>
                                </div>
                                <div class="flex flex-col items-end">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        <?php 
                                        if ($pengaduan['status'] == 'selesai') echo 'bg-green-100 text-green-800';
                                        elseif ($pengaduan['status'] == 'diproses') echo 'bg-yellow-100 text-yellow-800';
                                        else echo 'bg-red-100 text-red-800';
                                        ?>">
                                        <?php echo ucfirst($pengaduan['status']); ?>
                                    </span>
                                    <?php if ($unread > 0): ?>
                                        <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1 mt-1">
                                            <?php echo $unread; ?> baru
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Chat Area -->
            <div class="flex-1 bg-white rounded-lg shadow" x-data="{ selectedPengaduan: <?php echo $id_pengaduan; ?> }">
                <?php if ($pengaduan_detail): ?>
                    <!-- Chat Header -->
                    <div class="border-b p-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="font-bold">#<?php echo $pengaduan_detail['id']; ?> - <?php echo $pengaduan_detail['judul']; ?></h3>
                                <p class="text-sm text-gray-600">
                                    Status: 
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        <?php 
                                        if ($pengaduan_detail['status'] == 'selesai') echo 'bg-green-100 text-green-800';
                                        elseif ($pengaduan_detail['status'] == 'diproses') echo 'bg-yellow-100 text-yellow-800';
                                        else echo 'bg-red-100 text-red-800';
                                        ?>">
                                        <?php echo ucfirst($pengaduan_detail['status']); ?>
                                    </span>
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <a href="detail_pengaduan.php?id=<?php echo $pengaduan_detail['id']; ?>" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                                    Detail Pengaduan
                                </a>
                                <a href="riwayat_pengaduan.php" class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">
                                    Kembali
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Chat Messages -->
                    <div class="h-96 overflow-y-auto p-4 space-y-3" id="chatMessages">
                        <?php if (empty($chat_messages)): ?>
                            <div class="text-center text-gray-500 py-8">
                                Belum ada pesan. Mulai chat dengan tim kesiswaan untuk menindaklanjuti pengaduan Anda.
                            </div>
                        <?php else: ?>
                            <?php foreach ($chat_messages as $message): ?>
                                <div class="flex <?php echo $message['id_pengirim'] == $id_siswa ? 'justify-end' : 'justify-start'; ?>">
                                    <div class="max-w-xs lg:max-w-md">
                                        <div class="text-xs text-gray-500 mb-1">
                                            <?php echo $message['nama_lengkap']; ?> - <?php echo formatDate($message['timestamp']); ?>
                                        </div>
                                        <div class="<?php echo $message['id_pengirim'] == $id_siswa ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-800'; ?> 
                                                    rounded-lg px-4 py-2">
                                            <p class="text-sm"><?php echo $message['pesan']; ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Chat Input -->
                    <?php if ($pengaduan_detail['status'] != 'selesai'): ?>
                    <div class="border-t p-4">
                        <form method="POST" action="" class="flex gap-2">
                            <input type="text" name="pesan" required 
                                   class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" 
                                   placeholder="Ketik pesan Anda untuk tim kesiswaan...">
                            <button type="submit" 
                                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                                Kirim
                            </button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="border-t p-4 bg-gray-50">
                        <p class="text-center text-gray-600">
                            <strong>Pengaduan telah selesai.</strong> Chat tidak dapat dilanjutkan. Jika ada pertanyaan, silakan buat pengaduan baru.
                        </p>
                    </div>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="flex items-center justify-center h-full">
                        <div class="text-center">
                            <div class="text-6xl mb-4">💬</div>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">Pilih Pengaduan</h3>
                            <p class="text-gray-500">Pilih pengaduan dari daftar di kiri untuk memulai chat dengan tim kesiswaan</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Auto scroll to bottom of chat
        function scrollToBottom() {
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }

        // Scroll to bottom when page loads
        window.addEventListener('load', scrollToBottom);

        // Auto refresh chat every 30 seconds
        setInterval(() => {
            if (document.getElementById('chatMessages')) {
                location.reload();
            }
        }, 30000);

        // Typing indicator (simulated)
        let typingTimeout;
        document.querySelector('input[name="pesan"]')?.addEventListener('input', function() {
            clearTimeout(typingTimeout);
            // Could implement typing indicator here
        });
    </script>
</body>
</html>
