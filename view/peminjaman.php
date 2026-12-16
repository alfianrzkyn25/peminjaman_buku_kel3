<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('admin');
 include_once '../controller/c_pinjam.php';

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
    <h1 class="h3 fw-bold mb-1">Peminjaman</h1>
    <p class="text-muted mb-4">Anggota meminjam sendiri dari katalog. Di sini Anda memantau buku yang sedang dipinjam dan menerima pengembaliannya.</p>

    <div class="card border-0 shadow-sm p-4">
        <h2 class="h5 fw-bold mb-3 text-secondary">Sedang dipinjam</h2>
        <?php if ($resPinjam->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <caption class="small">Tenggat terdekat di atas.</caption>
                <thead class="table-light">
                    <tr class="small text-uppercase text-secondary">
                        <th scope="col">Anggota</th>
                        <th scope="col">Buku</th>
                        <th scope="col" class="d-none d-md-table-cell">Tgl pinjam</th>
                        <th scope="col">Jatuh tempo</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $resPinjam->fetch_assoc()): ?>
                    <?php $sisa = (int)(new DateTime('today'))->diff(new DateTime($row['tanggal_jatuh_tempo']))->format('%r%a'); ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($row['username']); ?></td>
                        <td><?= htmlspecialchars($row['judul']); ?></td>
                        <td class="d-none d-md-table-cell"><?= tgl_id($row['tanggal_pinjam']); ?></td>
                        <td>
                            <?= tgl_id($row['tanggal_jatuh_tempo']); ?>
                            <?php if ($sisa < 0): ?>
                                <div><span class="badge text-bg-danger">Terlambat <?= -$sisa; ?> hari</span></div>
                            <?php elseif ($sisa === 0): ?>
                                <div><span class="badge text-bg-warning">Hari ini</span></div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalKembali"
                                    data-id="<?= $row['id_peminjaman']; ?>" data-judul="<?= htmlspecialchars($row['judul']); ?>"
                                    aria-label="Terima pengembalian <?= htmlspecialchars($row['judul']); ?> dari <?= htmlspecialchars($row['username']); ?>">Terima kembali</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="text-muted text-center py-4 mb-0">Tidak ada buku yang sedang dipinjam.</p>
        <?php endif; ?>
    </div>
</div>
</main>
<?php include __DIR__ . '/partials/dialog_kembali.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>