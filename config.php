<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aplikasi_pengaduan');

// Koneksi Database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");

// Session
session_start();

// Fungsi helper
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

function isGuru() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'guru';
}

function isSiswa() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'siswa';
}

function isKesiswaan() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'kesiswaan';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function cleanInput($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

function formatDate($date) {
    return date('d/m/Y H:i', strtotime($date));
}

// Cek login
if (!isLoggedIn() && !in_array(basename($_SERVER['PHP_SELF']), ['login.php', 'index.php'])) {
    redirect('login.php');
}
?>
