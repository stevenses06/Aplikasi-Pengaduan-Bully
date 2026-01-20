<?php
require_once '../config.php';

// Cek apakah user adalah kesiswaan
if (!isKesiswaan()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $sql = "SELECT p.*, u.nama_lengkap, u.kelas 
            FROM pengaduan p 
            JOIN users u ON p.id_siswa = u.id 
            WHERE p.id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $pengaduan = $result->fetch_assoc();
        ?>
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">ID Pengaduan</label>
                    <p class="font-semibold">#<?php echo $pengaduan['id']; ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Status</label>
                    <p>
                        <span class="px-2 py-1 text-xs rounded-full 
                            <?php 
                            if ($pengaduan['status'] == 'selesai') echo 'bg-green-100 text-green-800';
                            elseif ($pengaduan['status'] == 'diproses') echo 'bg-yellow-100 text-yellow-800';
                            else echo 'bg-red-100 text-red-800';
                            ?>">
                            <?php echo ucfirst($pengaduan['status']); ?>
                        </span>
                    </p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Nama Siswa</label>
                    <p class="font-semibold"><?php echo $pengaduan['nama_lengkap']; ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Kelas</label>
                    <p class="font-semibold"><?php echo $pengaduan['kelas']; ?></p>
                </div>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-500">Judul Pengaduan</label>
                <p class="font-semibold"><?php echo $pengaduan['judul']; ?></p>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-500">Kategori</label>
                <p class="font-semibold"><?php echo str_replace('_', ' ', $pengaduan['kategori']); ?></p>
            </div>
            
            <div>
                <label class="text-sm font-medium text-gray-500">Deskripsi Kejadian</label>
                <p class="text-gray-700 whitespace-pre-wrap"><?php echo $pengaduan['deskripsi']; ?></p>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Tanggal Pengaduan</label>
                    <p class="font-semibold"><?php echo formatDate($pengaduan['tanggal_pengaduan']); ?></p>
                </div>
                <?php if ($pengaduan['tanggal_selesai']): ?>
                <div>
                    <label class="text-sm font-medium text-gray-500">Tanggal Selesai</label>
                    <p class="font-semibold"><?php echo formatDate($pengaduan['tanggal_selesai']); ?></p>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Chat History -->
            <?php
            $chat_history = $conn->query("SELECT c.*, u.nama_lengkap, u.role 
                                        FROM chat c 
                                        JOIN users u ON c.id_pengirim = u.id 
                                        WHERE c.id_pengaduan = $id 
                                        ORDER BY c.timestamp ASC");
            if ($chat_history->num_rows > 0):
            ?>
            <div class="border-t pt-4">
                <h4 class="font-semibold mb-3">Riwayat Chat</h4>
                <div class="space-y-3 max-h-64 overflow-y-auto">
                    <?php while ($chat = $chat_history->fetch_assoc()): ?>
                        <div class="flex <?php echo $chat['role'] == 'kesiswaan' ? 'justify-start' : 'justify-end'; ?>">
                            <div class="max-w-xs">
                                <div class="text-xs text-gray-500 mb-1">
                                    <?php echo $chat['nama_lengkap']; ?> - <?php echo formatDate($chat['timestamp']); ?>
                                </div>
                                <div class="<?php echo $chat['role'] == 'kesiswaan' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800'; ?> 
                                            rounded-lg px-3 py-2">
                                    <p class="text-sm"><?php echo $chat['pesan']; ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Action Buttons -->
            <div class="border-t pt-4">
                <div class="flex gap-2">
                    <a href="chat.php?id=<?php echo $pengaduan['id']; ?>" 
                       class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">
                        💬 Chat dengan Siswa
                    </a>
                    <button onclick="updateStatus(<?php echo $pengaduan['id']; ?>)" 
                            class="bg-yellow-500 hover:bg-yellow-700 text-white px-4 py-2 rounded">
                        🔄 Update Status
                    </button>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo '<p class="text-red-600">Data pengaduan tidak ditemukan.</p>';
    }
} else {
    echo '<p class="text-red-600">ID pengaduan tidak valid.</p>';
}
?>
