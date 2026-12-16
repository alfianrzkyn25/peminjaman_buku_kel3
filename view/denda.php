<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('admin');
include_once '../controller/c_denda.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Denda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $nav_aktif = 'denda'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">
    <?php tampil_flash(); ?>
    <h1 class="h3 fw-bold mb-4">Denda anggota</h1>

    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4">
                <h2 class="h5 fw-bold mb-1 text-secondary">Denda belum dibayar</h2>
                <p class="text-muted small mb-3">Denda muncul otomatis saat buku dikembalikan terlambat, rusak, atau hilang. Pengembalian dicatat di menu <a href="daftar_pengembalian.php">Pengembalian</a>.</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-uppercase small text-secondary">
                            <tr>
                                <th>ID PINJAM</th>
                                <th>PEMINJAM</th>
                                <th>BUKU</th>
                                <th>RINCIAN</th>
                                <th>TOTAL DENDA</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($resDenda && $resDenda->num_rows > 0): ?>
                                <?php while($row = $resDenda->fetch_assoc()): ?>
                                    <tr>
                                        <td class="text-muted">#TRX<?= $row['id_peminjaman']; ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($row['username']); ?></td>
                                        <td><?= htmlspecialchars($row['judul']); ?></td>
                                        <td class="small">
                                            <?php if ($row['jumlah_hari_terlambat'] > 0): ?>
                                                <div>Terlambat <?= $row['jumlah_hari_terlambat']; ?> hari (<?= rupiah($row['jumlah_hari_terlambat'] * $row['denda_per_hari']); ?>)</div>
                                            <?php endif; ?>
                                            <?php if ($row['kondisi'] !== 'baik'): ?>
                                                <div>Buku <?= $row['kondisi']; ?> (<?= rupiah($row['denda_kondisi']); ?>)</div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-danger fw-bold">Rp <?= number_format($row['total_denda'], 0, ',', '.'); ?></td>
                                        <td>
                                            <button class="btn btn-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalBayar<?= $row['id_denda']; ?>">
                                                Bayar Denda
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalBayar<?= $row['id_denda']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="" method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">Konfirmasi Pembayaran</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id_denda" value="<?= $row['id_denda']; ?>">
                                                        <p>Apakah Anda yakin telah menerima pembayaran denda dari <b><?= htmlspecialchars($row['username']); ?></b> sebesar:</p>
                                                        <h3 class="text-danger fw-bold">Rp <?= number_format($row['total_denda'], 0, ',', '.'); ?></h3>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" name="bayar_denda" class="btn btn-success fw-bold">Lunaskan Denda</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Tidak ada denda yang perlu dibayar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>