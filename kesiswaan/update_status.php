<?php
require_once '../config.php';

// Cek apakah user adalah kesiswaan
if (!isKesiswaan()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $status = cleanInput($_POST['status']);
    
    if ($id > 0 && in_array($status, ['menunggu', 'diproses', 'selesai'])) {
        $tanggal_selesai = $status == 'selesai' ? 'NOW()' : 'NULL';
        
        $sql = "UPDATE pengaduan SET status = '$status', tanggal_selesai = $tanggal_selesai WHERE id = $id";
        
        if ($conn->query($sql)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $conn->error]);
        }
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    }
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
