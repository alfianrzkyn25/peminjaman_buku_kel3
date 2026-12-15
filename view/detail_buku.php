<?php
include_once '../controller/c_buku.php'; // menyediakan $conn, dan menangani aksi hapus via query string

$id = $_GET['id'] ?? null;
$data = null;

if ($id) {
    $idEsc = mysqli_real_escape_string($conn, $id);
    $res = $conn->query("SELECT * FROM buku WHERE id_buku = '$idEsc'");
    $data = $res ? $res->fetch_assoc() : null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Detail Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">PERPUS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="daftar_buku.php">daftar Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="peminjaman.php">Peminjaman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="daftar_pengembalian.php">Daftar pengembalian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="denda.php">Denda & Kembali</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../controller/c_logout.php?aksi=logout">logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="daftar_buku.php">Daftar Buku</a></li>
            <li class="breadcrumb-item active">Detail Buku</li>
        </ol>
    </nav>

    <?php if (!$data): ?>
        <div class="alert alert-warning">Buku tidak ditemukan.</div>
        <a href="daftar_buku.php" class="btn btn-secondary">Kembali ke Daftar Buku</a>
    <?php else: ?>

        <div class="card border-0 shadow-sm">
            <div class="row g-0">
                <div class="col-md-4">
                    <?php if (!empty($data['foto']) && file_exists(__DIR__ . '/../assets/uploads/buku/' . $data['foto'])): ?>
                        <img src="../assets/uploads/buku/<?= htmlspecialchars($data['foto']); ?>"
                             alt="<?= htmlspecialchars($data['judul']); ?>"
                             class="img-fluid rounded-start h-100" style="object-fit:cover; width:100%; min-height:320px;">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light text-muted h-100"
                             style="min-height:320px;">Belum ada foto</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-8">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3"><?= htmlspecialchars($data['judul']); ?></h3>

                        <table class="table table-borderless mb-4" style="max-width: 480px;">
                            <tr>
                                <th class="text-muted" style="width:140px;">Pengarang</th>
                                <td>: <?= htmlspecialchars($data['penulis']); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Penerbit</th>
                                <td>: <?= htmlspecialchars($data['penerbit'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Tahun Terbit</th>
                                <td>: <?= htmlspecialchars($data['tahun_terbit'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Nomor Buku</th>
                                <td>: <?= htmlspecialchars($data['nomor_buku'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Stok</th>
                                <td>:
                                    <?php if ($data['stok'] > 0): ?>
                                        <span class="badge bg-success"><?= $data['stok']; ?> tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Stok habis</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>

                        <div class="d-flex gap-2">
                            <a href="edit_buku.php?id=<?= $data['id_buku']; ?>" class="btn btn-warning fw-bold px-4">Edit Buku</a>
                            <a href="daftar_buku.php?aksi=hapus&id=<?= $data['id_buku']; ?>"
                               class="btn btn-danger fw-bold px-4"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">Hapus Buku</a>
                            <a href="daftar_buku.php" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
