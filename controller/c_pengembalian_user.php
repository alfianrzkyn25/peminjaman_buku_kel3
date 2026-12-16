<?php
// Controller peminjam: kembalikan buku sendiri + riwayat pengembalian sendiri.
include_once __DIR__ . '/c_guard.php';
include_once __DIR__ . '/c_kembali.php';
include_once __DIR__ . '/../models/m_koneksi.php';
wajib_login('user');

$id_user_login = (int)$_SESSION['id_anggota'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_kembali'])) {
    // Tanggal kembali selalu hari ini: peminjam tidak boleh memundurkan tanggal untuk menghindari denda
    [$ok, $pesan] = proses_pengembalian(
        $conn,
        (int)($_POST['id_transaksi'] ?? 0),
        date('Y-m-d'),
        $_POST['kondisi'] ?? 'baik',
        trim($_POST['catatan'] ?? ''),
        $id_user_login
    );
    flash($ok ? 'ok' : 'gagal', $pesan);
    header('Location: ../view/pengembalian_user.php');
    exit;
}

$st = $conn->prepare("SELECT b.judul, pg.tanggal_kembali, pg.keterlambatan, pg.kondisi, pg.denda_total
                      FROM pengembalian pg
                      JOIN peminjaman p ON pg.id_transaksi = p.id_peminjaman
                      JOIN buku b ON p.id_buku = b.id_buku
                      WHERE p.id_anggota = ? ORDER BY pg.real_time DESC, pg.id_pengembalian DESC");
$st->bind_param('i', $id_user_login);
$st->execute();
$riwayatKembali = $st->get_result()->fetch_all(MYSQLI_ASSOC);
