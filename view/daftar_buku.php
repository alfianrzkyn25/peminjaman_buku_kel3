<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('admin');
include_once '../controller/c_buku.php';

$q = trim($_GET['q'] ?? '');
$result = cari_buku($conn, $q);
$jumlah = $result->num_rows;
$totalBuku = (int)$conn->query("SELECT COUNT(*) FROM buku")->fetch_row()[0];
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

<?php $nav_aktif = 'buku'; include __DIR__ . '/partials/navbar.php'; ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 mb-0 fw-bold">Daftar Koleksi Buku</h2>
            <p class="text-muted mb-0">Klik salah satu buku untuk melihat detail, mengedit, atau menghapus.</p>
        </div>
        <a href="edit_buku.php" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <?php include __DIR__ . '/partials/cari_buku.php'; ?>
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
                <?php if ($q !== ''): ?>
                    <p class="text-muted text-center">Tidak ada buku yang cocok dengan &ldquo;<?= htmlspecialchars($q); ?>&rdquo;. Periksa ejaan atau coba kata kunci lain.</p>
                <?php else: ?>
                    <p class="text-muted text-center">Belum ada buku di katalog. <a href="edit_buku.php">Tambah buku pertama</a>.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
