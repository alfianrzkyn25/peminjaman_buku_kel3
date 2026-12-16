<?php
include_once __DIR__ . '/c_guard.php';
include_once __DIR__ . '/c_kembali.php';
include_once __DIR__ . '/../models/m_koneksi.php';
wajib_login('user');

$id_anggota_login = (int)$_SESSION['id_anggota'];

$tampil = $_GET['tampil'] ?? 'semua';
if (!in_array($tampil, ['semua', 'aktif', 'selesai'], true)) {
    $tampil = 'semua';
}

// Urutan tetap: yang masih dipinjam dulu, tenggat terdekat paling atas; sisanya terbaru dulu
$st = $conn->prepare("SELECT p.id_peminjaman, b.id_buku, b.judul, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.status
                      FROM peminjaman p JOIN buku b ON p.id_buku = b.id_buku
                      WHERE p.id_anggota = ?
                      ORDER BY (p.status = 'dipinjam') DESC,
                               CASE WHEN p.status = 'dipinjam' THEN p.tanggal_jatuh_tempo END ASC,
                               p.tanggal_pinjam DESC, p.id_peminjaman DESC");
$st->bind_param('i', $id_anggota_login);
$st->execute();
$semuaPinjam = $st->get_result()->fetch_all(MYSQLI_ASSOC);

$hariIni = new DateTime('today');
$jumlah = ['semua' => 0, 'aktif' => 0, 'selesai' => 0];
$jumlahTerlambat = 0;
$dendaBerjalan = 0;
foreach ($semuaPinjam as &$r) {
    $r['aktif'] = $r['status'] === 'dipinjam';
    // sisa_hari negatif = terlambat
    $r['sisa_hari'] = (int)$hariIni->diff(new DateTime($r['tanggal_jatuh_tempo']))->format('%r%a');
    $r['denda_berjalan'] = ($r['aktif'] && $r['sisa_hari'] < 0) ? -$r['sisa_hari'] * DENDA_TERLAMBAT_PER_HARI : 0;
    $jumlah['semua']++;
    $jumlah[$r['aktif'] ? 'aktif' : 'selesai']++;
    if ($r['denda_berjalan'] > 0) {
        $jumlahTerlambat++;
        $dendaBerjalan += $r['denda_berjalan'];
    }
}
unset($r);

$resPinjam = array_values(array_filter($semuaPinjam, fn($r) =>
    $tampil === 'semua' || ($tampil === 'aktif') === $r['aktif']));

$st = $conn->prepare("SELECT COALESCE(SUM(total_denda), 0) FROM denda WHERE id_anggota = ? AND status_pembayaran = 'belum_bayar'");
$st->bind_param('i', $id_anggota_login);
$st->execute();
$dendaBelumBayar = (int)$st->get_result()->fetch_row()[0];
