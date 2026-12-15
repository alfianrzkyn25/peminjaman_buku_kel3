<?php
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

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard_user.php">PERPUS</a>

        <!-- Burger Icon (Bootstrap Default) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard_user.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="daftar_buku_user.php">Daftar Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="peminjaman_user.php">Peminjaman</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="denda_user.php">Denda & Kembali</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../controller/c_logout.php?aksi=logout">logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
<div class="container">
    <div class="row mb-4 text-center">
        <div class="col-12">
            <h2 class="fw-bold">Peminjaman</h2>
            <p class="text-muted">Untuk meminjam buku, buka halaman <a href="daftar_buku_user.php">Daftar Buku</a> lalu klik tombol "Pinjam" pada buku yang diinginkan.</p>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-9 col-md-12">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4">Peminjaman Saya</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>NO</th>
                                <th>Judul Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($resPinjam && $resPinjam->num_rows > 0): $no = 1; ?>
                            <?php while ($row = $resPinjam->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($row['judul']); ?></td>
                                    <td><?= $row['tanggal_pinjam']; ?></td>
                                    <td><?= $row['tanggal_jatuh_tempo']; ?></td>
                                    <td>
                                        <?php if ($row['status'] === 'dipinjam'): ?>
                                            <span class="badge bg-primary">Dipinjam</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Dikembalikan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">Belum ada peminjaman.</td></tr>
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
