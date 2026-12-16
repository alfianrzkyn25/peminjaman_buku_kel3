<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('user');
include_once '../controller/c_pengembalian_user.php'; // menyediakan $riwayatKembali
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Pengembalian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $nav_aktif = 'pengembalian'; include __DIR__ . '/partials/navbar.php'; ?>

<main class="py-4">
<div class="container">
    <?php tampil_flash(); ?>
    <h1 class="h3 fw-bold mb-1">Pengembalian saya</h1>
    <p class="text-muted mb-4">Untuk mengembalikan buku, buka <a href="peminjaman_user.php?tampil=aktif">Peminjaman</a> lalu klik Kembalikan.</p>

    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4">
                <h2 class="h5 fw-bold mb-3 text-secondary">Riwayat pengembalian</h2>
                <?php if ($riwayatKembali): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Buku</th>
                                <th scope="col">Tgl kembali</th>
                                <th scope="col" class="d-none d-md-table-cell">Terlambat</th>
                                <th scope="col">Kondisi</th>
                                <th scope="col" class="text-end">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($riwayatKembali as $r): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($r['judul']); ?></td>
                                <td><?= tgl_id($r['tanggal_kembali']); ?></td>
                                <td class="d-none d-md-table-cell"><?= $r['keterlambatan'] > 0 ? $r['keterlambatan'] . ' hari' : 'Tepat waktu'; ?></td>
                                <td>
                                    <?php if ($r['kondisi'] === 'hilang'): ?><span class="badge text-bg-danger">Hilang</span>
                                    <?php elseif ($r['kondisi'] === 'rusak'): ?><span class="badge text-bg-warning">Rusak</span>
                                    <?php else: ?><span class="badge text-bg-success">Baik</span><?php endif; ?>
                                </td>
                                <td class="text-end"><?= $r['denda_total'] > 0 ? rupiah($r['denda_total']) : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="small text-muted mt-3 mb-0">Denda yang belum dibayar ada di menu <a href="denda_user.php">Denda</a>.</p>
                <?php else: ?>
                    <p class="text-muted mb-0">Belum ada buku yang Anda kembalikan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
