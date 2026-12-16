<?php
// Controller peminjam: daftar + bayar denda sendiri. Selalu dibatasi ke id_anggota di session.
include_once __DIR__ . '/c_guard.php';
include_once __DIR__ . '/c_kembali.php'; // bayar_denda()
include_once __DIR__ . '/../models/m_koneksi.php';
wajib_login('user');

$id_user_login = (int)$_SESSION['id_anggota'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['proses_bayar'])) {
        $ok = bayar_denda($conn, (int)($_POST['id_denda'] ?? 0), $id_user_login);
        flash($ok ? 'ok' : 'gagal', $ok ? 'Pembayaran denda berhasil.' : 'Denda tidak ditemukan atau sudah lunas.');
    }
    header('Location: ../view/denda_user.php');
    exit;
}

$st = $conn->prepare("SELECT d.id_denda, b.judul, pg.kondisi, d.jumlah_hari_terlambat, d.denda_per_hari, d.denda_kondisi, d.total_denda
                      FROM denda d
                      JOIN pengembalian pg ON d.id_pengembalian = pg.id_pengembalian
                      JOIN peminjaman p ON pg.id_transaksi = p.id_peminjaman
                      JOIN buku b ON p.id_buku = b.id_buku
                      WHERE d.id_anggota = ? AND d.status_pembayaran = 'belum_bayar'
                      ORDER BY d.real_time DESC");
$st->bind_param('i', $id_user_login);
$st->execute();
$resDendaUser = $st->get_result();
