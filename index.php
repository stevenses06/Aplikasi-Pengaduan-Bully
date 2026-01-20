<?php
require_once 'config.php';

// Redirect ke dashboard jika sudah login
if (isLoggedIn()) {
    switch ($_SESSION['user_role']) {
        case 'admin':
            redirect('admin/dashboard.php');
            break;
        case 'guru':
            redirect('guru/dashboard.php');
            break;
        case 'siswa':
            redirect('siswa/dashboard.php');
            break;
        case 'kesiswaan':
            redirect('kesiswaan/dashboard.php');
            break;
    }
}

// Jika belum login, redirect ke halaman login
redirect('login.php');
?>
