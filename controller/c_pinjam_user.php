<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once '../models/m_koneksi.php';

// Fallback untuk sesi lama (sebelum id_anggota disimpan saat login)
if (!isset($_SESSION['id_anggota']) && isset($_SESSION['user'])) {
    $usernameEsc = mysqli_real_escape_string($conn, $_SESSION['user']);
    $cekUser = mysqli_query($conn, "SELECT id_anggota FROM anggota WHERE username = '$usernameEsc'");
    if ($row = mysqli_fetch_assoc($cekUser)) {
        $_SESSION['id_anggota'] = $row['id_anggota'];
    }
}

$id_anggota_login = $_SESSION['id_anggota'] ?? null;

// Ambil data Peminjaman milik user yang sedang login saja
$resPinjam = null;
if ($id_anggota_login) {
    $idAnggotaEsc = mysqli_real_escape_string($conn, $id_anggota_login);
    $queryPinjam = "SELECT p.id_peminjaman, b.judul, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.status 
                    FROM peminjaman p
                    JOIN buku b ON p.id_buku = b.id_buku
                    WHERE p.id_anggota = '$idAnggotaEsc'
                    ORDER BY p.real_time DESC";
    $resPinjam = $conn->query($queryPinjam);
}
?>
