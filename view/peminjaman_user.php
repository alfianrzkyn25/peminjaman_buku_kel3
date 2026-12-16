<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('user');
 include_once '../controller/c_pinjam_user.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus </title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- Custom CSS dari folder assets -->
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<?php $nav_aktif = 'peminjaman'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">
    <?php tampil_flash(); ?>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Peminjaman saya</h1>
            <p class="text-muted mb-0">Masa pinjam 7 hari. Terlambat dikenai denda <?= rupiah(DENDA_TERLAMBAT_PER_HARI); ?> per hari.</p>
        </div>
        <a href="daftar_buku_user.php" class="btn btn-primary">Pinjam buku</a>
    </div>

    <?php if ($jumlahTerlambat > 0): ?>
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
            <span><strong><?= $jumlahTerlambat; ?> buku terlambat.</strong> Denda berjalan <?= rupiah($dendaBerjalan); ?> dan terus bertambah setiap hari.</span>
            <a href="?tampil=aktif" class="btn btn-sm btn-warning fw-bold">Lihat buku dipinjam</a>
        </div>
    <?php endif; ?>
    <?php if ($dendaBelumBayar > 0): ?>
        <div class="alert alert-danger d-flex flex-wrap justify-content-between align-items-center gap-2" role="status">
            <span>Denda belum dibayar: <strong><?= rupiah($dendaBelumBayar); ?></strong></span>
            <a href="denda_user.php" class="btn btn-sm btn-danger fw-bold">Bayar denda</a>
        </div>
    <?php endif; ?>

    <?php $tab = ['semua' => 'Semua', 'aktif' => 'Sedang dipinjam', 'selesai' => 'Sudah dikembalikan']; ?>
    <ul class="nav nav-pills mb-3 gap-1" aria-label="Filter peminjaman">
        <?php foreach ($tab as $kunci => $label): ?>
            <li class="nav-item">
                <a class="nav-link<?= $tampil === $kunci ? ' active' : ''; ?>" href="?tampil=<?= $kunci; ?>"<?= $tampil === $kunci ? ' aria-current="page"' : ''; ?>>
                    <?= $label; ?> <span class="badge <?= $tampil === $kunci ? 'text-bg-light' : 'text-bg-secondary'; ?>"><?= $jumlah[$kunci]; ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="card border-0 shadow-sm">
        <?php if ($resPinjam): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <caption class="px-3 pt-2 small">Sedang dipinjam tampil lebih dulu, tenggat terdekat di atas.</caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Judul buku</th>
                            <th scope="col" class="d-none d-lg-table-cell">Tgl pinjam</th>
                            <th scope="col" class="d-none d-md-table-cell">Jatuh tempo</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($resPinjam as $row): ?>
                        <tr>
                            <td class="fw-bold">
                                <a class="text-decoration-none text-reset" href="detail_buku_user.php?id=<?= $row['id_buku']; ?>"><?= htmlspecialchars($row['judul']); ?></a>
                            </td>
                            <td class="d-none d-lg-table-cell"><?= tgl_id($row['tanggal_pinjam']); ?></td>
                            <td class="d-none d-md-table-cell"><?= tgl_id($row['tanggal_jatuh_tempo']); ?></td>
                            <td>
                                <?php if (!$row['aktif']): ?>
                                    <span class="badge text-bg-success">Dikembalikan</span>
                                <?php elseif ($row['sisa_hari'] < 0): ?>
                                    <span class="badge text-bg-danger">Terlambat <?= -$row['sisa_hari']; ?> hari</span>
                                    <div class="small text-danger">Denda berjalan <?= rupiah($row['denda_berjalan']); ?></div>
                                <?php elseif ($row['sisa_hari'] === 0): ?>
                                    <span class="badge text-bg-warning">Jatuh tempo hari ini</span>
                                <?php elseif ($row['sisa_hari'] <= 2): ?>
                                    <span class="badge text-bg-warning">Sisa <?= $row['sisa_hari']; ?> hari</span>
                                <?php else: ?>
                                    <span class="badge text-bg-primary">Sisa <?= $row['sisa_hari']; ?> hari</span>
                                <?php endif; ?>
                                <?php if ($row['aktif']): ?>
                                    <div class="small text-muted d-md-none">Tenggat <?= tgl_id($row['tanggal_jatuh_tempo']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ($row['aktif']): ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalKembali"
                                            data-id="<?= $row['id_peminjaman']; ?>" data-judul="<?= htmlspecialchars($row['judul']); ?>"
                                            aria-label="Kembalikan buku <?= htmlspecialchars($row['judul']); ?>">Kembalikan</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($jumlah['semua'] === 0): ?>
            <div class="text-center py-5 px-3">
                <p class="mb-3">Anda belum pernah meminjam buku. Pilih buku di katalog, lalu klik &ldquo;Pinjam&rdquo; di halaman detailnya.</p>
                <a href="daftar_buku_user.php" class="btn btn-primary">Cari buku</a>
            </div>
        <?php else: ?>
            <div class="text-center py-5 px-3">
                <p class="mb-3"><?= $tampil === 'aktif' ? 'Tidak ada buku yang sedang Anda pinjam.' : 'Belum ada buku yang Anda kembalikan.'; ?></p>
                <a href="?tampil=semua" class="btn btn-outline-secondary">Lihat semua peminjaman</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</main>

<?php include __DIR__ . '/partials/dialog_kembali.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
