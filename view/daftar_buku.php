<?php
include_once '../controller/c_buku.php';

$query = "SELECT * FROM buku ORDER BY judul ASC";
$result = $conn->query($query);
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
    <style>
        .buku-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .buku-card {
            transition: transform .15s ease, box-shadow .15s ease;
            cursor: pointer;
            height: 100%;
        }
        .buku-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.12) !important;
        }
        .buku-card-foto {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }
        .buku-card-foto-kosong {
            width: 100%;
            height: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f3f5;
            color: #adb5bd;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">PERPUS</a>
        
        <!-- Burger Icon (Bootstrap Default) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="daftar_buku.php">daftar Buku</a>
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 mb-0 fw-bold">Daftar Koleksi Buku</h2>
            <p class="text-muted mb-0">Klik salah satu buku untuk melihat detail, mengedit, atau menghapus.</p>
        </div>
        <a href="edit_buku.php" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="detail_buku.php?id=<?= $row['id_buku']; ?>" class="buku-card-link">
                        <div class="card shadow-sm border-0 buku-card">
                            <?php if (!empty($row['foto']) && file_exists(__DIR__ . '/../assets/uploads/buku/' . $row['foto'])): ?>
                                <img src="../assets/uploads/buku/<?= htmlspecialchars($row['foto']); ?>"
                                     alt="<?= htmlspecialchars($row['judul']); ?>" class="buku-card-foto">
                            <?php else: ?>
                                <div class="buku-card-foto-kosong">Belum ada foto</div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h6 class="fw-bold mb-1 text-truncate" title="<?= htmlspecialchars($row['judul']); ?>">
                                    <?= htmlspecialchars($row['judul']); ?>
                                </h6>
                                <p class="text-muted small mb-2 text-truncate"><?= htmlspecialchars($row['penulis']); ?></p>
                                <?php if ($row['stok'] > 0): ?>
                                    <span class="badge bg-success">Stok: <?= $row['stok']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Stok Habis</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-muted text-center">Belum ada data buku.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
