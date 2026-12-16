<?php
// Controller admin: daftar denda + pelunasan. Pengembalian ada di c_pengembalian.php.
include_once __DIR__ . '/c_guard.php';
include_once __DIR__ . '/c_kembali.php';
include_once __DIR__ . '/../models/m_koneksi.php';
wajib_login('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['bayar_denda'])) {
        $ok = bayar_denda($conn, (int)($_POST['id_denda'] ?? 0));
        flash($ok ? 'ok' : 'gagal', $ok ? 'Denda berhasil dilunasi.' : 'Denda tidak ditemukan atau sudah lunas.');
    }
    header('Location: ../view/denda.php');
    exit;
}

$resDenda = $conn->query("SELECT d.id_denda, a.username, b.judul, pg.kondisi,
               d.jumlah_hari_terlambat, d.denda_per_hari, d.denda_kondisi, d.total_denda, p.id_peminjaman
               FROM denda d
               JOIN anggota a ON d.id_anggota = a.id_anggota
               JOIN pengembalian pg ON d.id_pengembalian = pg.id_pengembalian
               JOIN peminjaman p ON pg.id_transaksi = p.id_peminjaman
               JOIN buku b ON p.id_buku = b.id_buku
               WHERE d.status_pembayaran = 'belum_bayar'
               ORDER BY d.real_time DESC");
