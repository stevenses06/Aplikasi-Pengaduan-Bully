<?php
require_once '../config.php';

// Cek apakah user adalah kesiswaan
if (!isKesiswaan()) {
    redirect('../login.php');
}

$id_pengaduan = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$id_kesiswaan = $_SESSION['user_id'];

// Ambil daftar pengaduan yang bisa di-chat
$pengaduan_list = $conn->query("SELECT p.*, u.nama_lengkap, u.kelas 
                                FROM pengaduan p 
                                JOIN users u ON p.id_siswa = u.id 
                                ORDER BY p.tanggal_pengaduan DESC");

// Ambil detail pengaduan jika ada ID
$pengaduan_detail = null;
$chat_messages = [];
if ($id_pengaduan > 0) {
    $result = $conn->query("SELECT p.*, u.nama_lengkap, u.kelas 
                           FROM pengaduan p 
                           JOIN users u ON p.id_siswa = u.id 
                           WHERE p.id = $id_pengaduan");
    if ($result->num_rows > 0) {
        $pengaduan_detail = $result->fetch_assoc();
        
        // Ambil chat messages
        $chat_result = $conn->query("SELECT c.*, u1.nama_lengkap as nama_pengirim, u1.role as role_pengirim
                                    FROM chat c 
                                    JOIN users u1 ON c.id_pengirim = u1.id 
                                    WHERE c.id_pengaduan = $id_pengaduan 
                                    ORDER BY c.timestamp ASC");
        while ($row = $chat_result->fetch_assoc()) {
            $chat_messages[] = $row;
        }
    }
}

// Proses kirim chat
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $id_pengaduan > 0) {
    $pesan = cleanInput($_POST['pesan']);
    $id_penerima = $pengaduan_detail['id_siswa'];
    
    $sql = "INSERT INTO chat (id_pengaduan, id_pengirim, id_penerima, pesan) 
            VALUES ($id_pengaduan, $id_kesiswaan, $id_penerima, '$pesan')";
    
    if ($conn->query($sql) === TRUE) {
        // Update status pengaduan menjadi diproses
        $conn->query("UPDATE pengaduan SET status = 'diproses' WHERE id = $id_pengaduan");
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
    <title>Chat Kesiswaan - Aplikasi Pengaduan Bully</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-purple-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Chat dengan Siswa</h1>
            <div class="flex items-center space-x-4">
                <span><?php echo $_SESSION['nama_lengkap']; ?></span>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-700 px-4 py-2 rounded text-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <div class="flex gap-4">
            <!-- Sidebar - Daftar Pengaduan -->
            <div class="w-80 bg-white rounded-lg shadow p-4">
                <h3 class="font-bold mb-4">Daftar Pengaduan</h3>
                <div class="space-y-2 max-h-96 overflow-y-auto">
                    <?php while ($pengaduan = $pengaduan_list->fetch_assoc()): ?>
                        <?php
                        // Hitung unread messages
                        $unread = $conn->query("SELECT COUNT(*) as total FROM chat 
                                              WHERE id_pengaduan = {$pengaduan['id']} 
                                              AND id_penerima = $id_kesiswaan 
                                              AND id_pengirim != $id_kesiswaan")->fetch_assoc()['total'];
                        ?>
                        <a href="chat.php?id=<?php echo $pengaduan['id']; ?>" 
                           class="block p-3 rounded-lg border <?php echo $id_pengaduan == $pengaduan['id'] ? 'border-purple-500 bg-purple-50' : 'border-gray-200 hover:bg-gray-50'; ?>">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="font-semibold text-sm"><?php echo $pengaduan['nama_lengkap']; ?></div>
                                    <div class="text-xs text-gray-600"><?php echo $pengaduan['kelas']; ?></div>
                                    <div class="text-xs text-gray-700 mt-1"><?php echo substr($pengaduan['judul'], 0, 30) . '...'; ?></div>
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
                                            <?php echo $unread; ?>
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
                                <h3 class="font-bold"><?php echo $pengaduan_detail['judul']; ?></h3>
                                <p class="text-sm text-gray-600">
                                    <?php echo $pengaduan_detail['nama_lengkap']; ?> (<?php echo $pengaduan_detail['kelas']; ?>)
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <a href="detail_pengaduan.php?id=<?php echo $pengaduan_detail['id']; ?>" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                                    Detail Pengaduan
                                </a>
                                <button onclick="updateStatus(<?php echo $pengaduan_detail['id']; ?>, 'selesai')" 
                                        class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
                                    Tandai Selesai
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Chat Messages -->
                    <div class="h-96 overflow-y-auto p-4 space-y-3" id="chatMessages">
                        <?php if (empty($chat_messages)): ?>
                            <div class="text-center text-gray-500 py-8">
                                Belum ada pesan. Mulai chat dengan siswa untuk menindaklanjuti pengaduan.
                            </div>
                        <?php else: ?>
                            <?php foreach ($chat_messages as $message): ?>
                                <div class="flex <?php echo $message['id_pengirim'] == $id_kesiswaan ? 'justify-end' : 'justify-start'; ?>">
                                    <div class="max-w-xs lg:max-w-md">
                                        <div class="<?php echo $message['id_pengirim'] == $id_kesiswaan ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-800'; ?> 
                                                    rounded-lg px-4 py-2">
                                            <p class="text-sm"><?php echo $message['pesan']; ?></p>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1 <?php echo $message['id_pengirim'] == $id_kesiswaan ? 'text-right' : ''; ?>">
                                            <?php echo formatDate($message['timestamp']); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Chat Input -->
                    <div class="border-t p-4">
                        <form method="POST" action="" class="flex gap-2">
                            <input type="hidden" name="id_pengaduan" value="<?php echo $id_pengaduan; ?>">
                            <input type="text" name="pesan" required 
                                   class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" 
                                   placeholder="Ketik pesan Anda...">
                            <button type="submit" 
                                    class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg">
                                Kirim
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="flex items-center justify-center h-full">
                        <div class="text-center">
                            <div class="text-6xl mb-4">💬</div>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">Pilih Pengaduan</h3>
                            <p class="text-gray-500">Pilih pengaduan dari daftar di kiri untuk memulai chat</p>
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

        // Update status pengaduan
        function updateStatus(id, status) {
            if (confirm('Apakah Anda yakin ingin mengubah status menjadi ' + status + '?')) {
                fetch('update_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id + '&status=' + status
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Status berhasil diubah!');
                        location.reload();
                    } else {
                        alert('Gagal mengubah status!');
                    }
                });
            }
        }

        // Auto refresh chat every 30 seconds
        setInterval(() => {
            if (document.getElementById('chatMessages')) {
                location.reload();
            }
        }, 30000);
    </script>
</body>
</html>
