<?php
require_once '../config.php';

// Cek apakah user adalah siswa
if (!isSiswa()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$id_siswa = $_SESSION['user_id'];

if ($id > 0) {
    $sql = "SELECT * FROM pengaduan WHERE id = $id AND id_siswa = $id_siswa";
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
            
            <?php if ($pengaduan['status'] == 'diproses' || $pengaduan['status'] == 'menunggu'): ?>
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                <p class="text-sm text-blue-700">
                    <strong>Informasi:</strong> Pengaduan Anda sedang dalam proses penanganan oleh tim kesiswaan. Anda dapat chat dengan tim kesiswaan untuk informasi lebih lanjut.
                </p>
                <div class="mt-3">
                    <a href="chat.php?id=<?php echo $pengaduan['id']; ?>" 
                       class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                        Chat dengan Kesiswaan
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($pengaduan['status'] == 'selesai'): ?>
            <div class="bg-green-50 border-l-4 border-green-400 p-4">
                <p class="text-sm text-green-700">
                    <strong>Selesai:</strong> Pengaduan Anda telah selesai ditangani. Terima kasih telah melaporkan kasus ini.
                </p>
            </div>
            <?php endif; ?>
        </div>
        <?php
    } else {
        echo '<p class="text-red-600">Data pengaduan tidak ditemukan.</p>';
    }
} else {
    echo '<p class="text-red-600">ID pengaduan tidak valid.</p>';
}
?>
