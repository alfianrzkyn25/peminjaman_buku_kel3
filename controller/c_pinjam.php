<?php
include_once __DIR__ . '/c_guard.php';
include_once __DIR__ . '/../models/m_koneksi.php';
wajib_login('admin');

// Peminjaman berjalan, tenggat terdekat dulu. Peminjaman dibuat anggota sendiri dari katalog.
$resPinjam = $conn->query("SELECT p.id_peminjaman, a.username, b.judul, p.tanggal_pinjam, p.tanggal_jatuh_tempo
                           FROM peminjaman p
                           JOIN anggota a ON p.id_anggota = a.id_anggota
                           JOIN buku b ON p.id_buku = b.id_buku
                           WHERE p.status = 'dipinjam'
                           ORDER BY p.tanggal_jatuh_tempo ASC");
