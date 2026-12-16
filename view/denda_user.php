<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('user');
include_once '../controller/c_denda_user.php'; // menyediakan $resDendaUser; memproses bayar denda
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
    <h1 class="h3 fw-bold mb-1">Denda saya</h1>
    <p class="text-muted mb-4">Denda muncul saat buku dikembalikan terlambat, rusak, atau hilang. Mengembalikan buku ada di menu <a href="pengembalian_user.php">Pengembalian</a>.</p>

    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h2 class="h5 fw-bold mb-3 text-secondary">Belum dibayar</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase small text-secondary">
                            <tr>
                                <th scope="col">Buku</th>
                                <th scope="col">Rincian</th>
                                <th scope="col">Total</th>
                                <th scope="col"><span class="visually-hidden">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($resDendaUser->num_rows > 0): ?>
                            <?php while ($row = $resDendaUser->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($row['judul']); ?></td>
                                    <td class="small">
                                        <?php if ($row['jumlah_hari_terlambat'] > 0): ?>
                                            <div>Terlambat <?= $row['jumlah_hari_terlambat']; ?> hari (<?= rupiah($row['jumlah_hari_terlambat'] * $row['denda_per_hari']); ?>)</div>
                                        <?php endif; ?>
                                        <?php if ($row['kondisi'] !== 'baik'): ?>
                                            <div>Buku <?= $row['kondisi']; ?> (<?= rupiah($row['denda_kondisi']); ?>)</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-danger fw-bold text-nowrap"><?= rupiah($row['total_denda']); ?></td>
                                    <td class="text-end">
                                        <form method="POST" onsubmit="return confirm('Bayar denda <?= rupiah($row['total_denda']); ?> untuk buku ini?')">
                                            <input type="hidden" name="id_denda" value="<?= $row['id_denda']; ?>">
                                            <button type="submit" name="proses_bayar" class="btn btn-sm btn-success fw-bold px-3"
                                                    aria-label="Bayar denda buku <?= htmlspecialchars($row['judul']); ?>">Bayar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada denda yang perlu dibayar.</td></tr>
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
