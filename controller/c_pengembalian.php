<?php
include_once __DIR__ . '/c_guard.php';
include_once __DIR__ . '/../models/m_koneksi.php';
wajib_login('admin');
include_once __DIR__ . '/c_kembali.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_kembali'])) {
    [$ok, $pesan] = proses_pengembalian(
        $conn,
        (int)($_POST['id_transaksi'] ?? 0),
        $_POST['tgl_kembali'] ?? date('Y-m-d'),
        $_POST['kondisi'] ?? 'baik',
        trim($_POST['catatan'] ?? '')
    );
    flash($ok ? 'ok' : 'gagal', $pesan);
    header('Location: ../view/daftar_pengembalian.php');
    exit;
}


// Fungsi untuk menampilkan data sesuai database
// Query ini menggabungkan tabel pengembalian, peminjaman, anggota, dan buku
$queryTampil = "SELECT 
                    pg.id_pengembalian, 
                    p.id_peminjaman, 
                    a.username, 
                    b.judul, 
                    pg.tanggal_kembali, 
                    pg.keterlambatan, 
                    pg.kondisi, 
                    pg.denda_total, 
                    pg.catatan
                FROM pengembalian pg
                JOIN peminjaman p ON pg.id_transaksi = p.id_peminjaman
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN buku b ON p.id_buku = b.id_buku
                ORDER BY pg.real_time DESC";

$resKembali = $conn->query($queryTampil);
?>