<?php
// Inti pengembalian: pengembalian dipakai c_pengembalian.php (admin) dan c_pengembalian_user.php; bayar denda dipakai c_denda.php dan c_denda_user.php.
const DENDA_TERLAMBAT_PER_HARI = 2000;
// shortcut: nominal tetap per kondisi karena tabel buku belum punya kolom harga, upgrade: denda hilang = buku.harga
const DENDA_KONDISI = ['baik' => 0, 'rusak' => 25000, 'hilang' => 100000];

/** Hitung denda. Terlambat dan kondisi dijumlahkan. */
function hitung_denda(string $jatuh_tempo, string $tgl_kembali, string $kondisi): array {
    $hari = 0;
    $a = new DateTime($jatuh_tempo);
    $b = new DateTime($tgl_kembali);
    if ($b > $a) {
        $hari = $b->diff($a)->days;
    }
    $denda_kondisi = DENDA_KONDISI[$kondisi] ?? 0;
    return [
        'hari'          => $hari,
        'denda_telat'   => $hari * DENDA_TERLAMBAT_PER_HARI,
        'denda_kondisi' => $denda_kondisi,
        'total'         => $hari * DENDA_TERLAMBAT_PER_HARI + $denda_kondisi,
    ];
}

/**
 * Proses 1 pengembalian. $id_anggota diisi untuk peminjam: hanya boleh mengembalikan pinjaman miliknya.
 * @return array [bool sukses, string pesan]
 */
function proses_pengembalian(mysqli $conn, int $id_transaksi, string $tgl_kembali, string $kondisi, string $catatan, ?int $id_anggota = null): array {
    if (!isset(DENDA_KONDISI[$kondisi])) {
        return [false, 'Kondisi buku tidak dikenal.'];
    }
    if (!DateTime::createFromFormat('Y-m-d', $tgl_kembali)) {
        return [false, 'Tanggal kembali tidak valid.'];
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn->begin_transaction();
    try {
        // FOR UPDATE: dua klik "kembalikan" bersamaan tidak menambah stok dua kali
        $st = $conn->prepare("SELECT id_anggota, id_buku, tanggal_jatuh_tempo FROM peminjaman WHERE id_peminjaman = ? AND status = 'dipinjam' FOR UPDATE");
        $st->bind_param('i', $id_transaksi);
        $st->execute();
        $p = $st->get_result()->fetch_assoc();
        if (!$p || ($id_anggota !== null && (int)$p['id_anggota'] !== $id_anggota)) {
            $conn->rollback();
            return [false, 'Peminjaman tidak ditemukan atau sudah dikembalikan.'];
        }

        $d = hitung_denda($p['tanggal_jatuh_tempo'], $tgl_kembali, $kondisi);

        $st = $conn->prepare("UPDATE peminjaman SET status = 'dikembalikan' WHERE id_peminjaman = ?");
        $st->bind_param('i', $id_transaksi);
        $st->execute();

        $st = $conn->prepare("INSERT INTO pengembalian (id_transaksi, tanggal_kembali, keterlambatan, denda_total, kondisi, catatan) VALUES (?,?,?,?,?,?)");
        $st->bind_param('isiiss', $id_transaksi, $tgl_kembali, $d['hari'], $d['total'], $kondisi, $catatan);
        $st->execute();
        $id_pengembalian = $conn->insert_id;

        if ($d['total'] > 0) {
            $per_hari = DENDA_TERLAMBAT_PER_HARI;
            $st = $conn->prepare("INSERT INTO denda (id_pengembalian, id_anggota, jumlah_hari_terlambat, denda_per_hari, denda_kondisi, total_denda, status_pembayaran) VALUES (?,?,?,?,?,?, 'belum_bayar')");
            $st->bind_param('iiiiii', $id_pengembalian, $p['id_anggota'], $d['hari'], $per_hari, $d['denda_kondisi'], $d['total']);
            $st->execute();
        }

        // Buku hilang tidak kembali ke rak, jadi stok tidak bertambah
        if ($kondisi !== 'hilang') {
            $st = $conn->prepare("UPDATE buku SET stok = stok + 1 WHERE id_buku = ?");
            $st->bind_param('i', $p['id_buku']);
            $st->execute();
        }

        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        return [false, 'Pengembalian gagal diproses. Data tidak berubah, silakan coba lagi.'];
    }

    $pesan = $kondisi === 'hilang' ? 'Buku dicatat hilang.' : 'Buku berhasil dikembalikan.';
    if ($d['total'] > 0) {
        $pesan .= ' Denda Rp ' . number_format($d['total'], 0, ',', '.') . ' perlu dibayar.';
    }
    return [true, $pesan];
}

/** Bayar denda. $id_anggota diisi untuk peminjam: hanya denda miliknya. */
function bayar_denda(mysqli $conn, int $id_denda, ?int $id_anggota = null): bool {
    $sql = "UPDATE denda SET status_pembayaran = 'lunas', tanggal_bayar = CURDATE() WHERE id_denda = ? AND status_pembayaran = 'belum_bayar'";
    if ($id_anggota !== null) {
        $st = $conn->prepare($sql . ' AND id_anggota = ?');
        $st->bind_param('ii', $id_denda, $id_anggota);
    } else {
        $st = $conn->prepare($sql);
        $st->bind_param('i', $id_denda);
    }
    $st->execute();
    return $st->affected_rows > 0;
}
