<?php
// Controller untuk fitur "Pinjam" dari halaman Detail Buku.
// Di-include dari view/detail_buku_user.php SEBELUM ada output HTML,
// supaya header("Location: ...") pada proses redirect bisa berjalan.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once '../models/m_koneksi.php';

// Pastikan hanya user yang sudah login yang bisa meminjam
if (!isset($_SESSION['id_anggota'])) {
    // Fallback untuk sesi lama (sebelum id_anggota disimpan saat login)
    if (isset($_SESSION['user'])) {
        $usernameEsc = mysqli_real_escape_string($conn, $_SESSION['user']);
        $cekUser = mysqli_query($conn, "SELECT id_anggota FROM anggota WHERE username = '$usernameEsc'");
        if ($row = mysqli_fetch_assoc($cekUser)) {
            $_SESSION['id_anggota'] = $row['id_anggota'];
        }
    }
}

$pesan_pinjam = null; // ['sukses'|'gagal', pesan]

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pinjam_buku'])) {

    $id_buku_redirect = isset($_POST['id_buku']) ? (int) $_POST['id_buku'] : 0;

    if (!isset($_SESSION['id_anggota'])) {
        $pesan_pinjam = ['gagal', 'Sesi login tidak ditemukan. Silakan login ulang.'];
    } else {
        $id_anggota  = $_SESSION['id_anggota'];
        $id_buku     = $_POST['id_buku'];
        $tgl_pinjam  = date('Y-m-d');
        $tgl_jatuh_tempo = date('Y-m-d', strtotime($tgl_pinjam . ' + 7 days'));

        // Cek stok terlebih dahulu
        $idBukuEsc = mysqli_real_escape_string($conn, $id_buku);
        $cekStok = mysqli_query($conn, "SELECT judul, stok FROM buku WHERE id_buku = '$idBukuEsc'");
        $bukuRow = $cekStok ? mysqli_fetch_assoc($cekStok) : null;

        if (!$bukuRow || $bukuRow['stok'] < 1) {
            $pesan_pinjam = ['gagal', 'Stok buku tidak tersedia.'];
        } else {
            mysqli_begin_transaction($conn);
            try {
                $sqlPinjam = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_jatuh_tempo, status)
                              VALUES ('$id_anggota', '$idBukuEsc', '$tgl_pinjam', '$tgl_jatuh_tempo', 'dipinjam')";
                mysqli_query($conn, $sqlPinjam);

                $sqlUpdateStok = "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$idBukuEsc' AND stok > 0";
                mysqli_query($conn, $sqlUpdateStok);

                mysqli_commit($conn);

                $judul = htmlspecialchars($bukuRow['judul'], ENT_QUOTES);
                echo "<script>alert('Berhasil meminjam buku: $judul'); window.location.href='detail_buku_user.php?id=$id_buku_redirect';</script>";
                exit();
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $pesan_pinjam = ['gagal', 'Gagal memproses peminjaman: ' . $conn->error];
            }
        }
    }
}
?>
