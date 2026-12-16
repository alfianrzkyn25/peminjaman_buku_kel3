<?php
// Pintu masuk: belum login -> login, admin -> dashboard admin, peminjam -> dashboard peminjam.
session_start();
if (empty($_SESSION['id_anggota']) || empty($_SESSION['role'])) {
    $tujuan = 'view/login.php';
} else {
    $tujuan = $_SESSION['role'] === 'admin' ? 'view/dashboard.php' : 'view/dashboard_user.php';
}
header('Location: ' . $tujuan);
exit;
