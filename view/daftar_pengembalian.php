<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('admin');
include_once '../controller/c_pengembalian.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Daftar Pengembalian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $nav_aktif = 'pengembalian'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">
    <?php tampil_flash(); ?>
    <h1 class="h3 fw-bold mb-4">Pengembalian buku</h1>

    <p class="text-muted mb-4">Pengembalian dicatat dari menu <a href="peminjaman.php">Peminjaman</a> (tombol Terima kembali). Denda yang timbul ada di menu <a href="denda.php">Denda</a>.</p>

        <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr class="small text-uppercase text-secondary">
                        <th>ID Kembali</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tgl Kembali</th>
                        <th>Terlambat</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($resKembali && $resKembali->num_rows > 0): ?>
                        <?php while($row = $resKembali->fetch_assoc()): ?>
                            <tr>
                                <td class="text-muted">#KB-<?= $row['id_pengembalian']; ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['username']); ?></td>
                                <td><?= htmlspecialchars($row['judul']); ?></td>
                                <td><?= date('d M Y', strtotime($row['tanggal_kembali'])); ?></td>
                                <td>
                                    <?php if($row['keterlambatan'] > 0): ?>
                                        <span class="text-danger"><?= $row['keterlambatan']; ?> Hari</span>
                                    <?php else: ?>
                                        <span class="text-success">Tepat Waktu</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['kondisi'] === 'hilang'): ?>
                                        <span class="badge text-bg-danger">Hilang</span>
                                    <?php elseif ($row['kondisi'] === 'rusak'): ?>
                                        <span class="badge text-bg-warning">Rusak</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-success">Baik</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold <?= $row['denda_total'] > 0 ? 'text-danger' : 'text-muted'; ?>">
                                    Rp <?= number_format($row['denda_total'], 0, ',', '.'); ?>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($row['catatan'] ?: '-'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data pengembalian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>