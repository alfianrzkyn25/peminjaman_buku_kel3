<?php
include_once __DIR__ . '/../controller/c_guard.php';
wajib_login('admin');
include_once '../controller/c_buku.php'; 

$id = $_GET['id'] ?? null;
$data = null;

if ($id) {
    // Ambil data buku untuk diedit
    $res = $conn->query("SELECT * FROM buku WHERE id_buku = '$id'");
    $data = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Edit' : 'Tambah'; ?> Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><?= $id ? 'Update Data' : 'Input Baru'; ?> Buku</h5>
        </div>
        <div class="card-body">
            <form action="../controller/c_buku.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_buku" value="<?= $data['id_buku'] ?? ''; ?>">

                <div class="mb-3 text-center">
                    <?php if (!empty($data['foto']) && file_exists(__DIR__ . '/../assets/uploads/buku/' . $data['foto'])): ?>
                        <img src="../assets/uploads/buku/<?= htmlspecialchars($data['foto']); ?>"
                             alt="Foto buku saat ini" class="img-thumbnail mb-2" style="max-height:160px;">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light border rounded mx-auto mb-2"
                             style="width:120px; height:160px; color:#aaa; font-size:0.8rem;">
                            Belum ada foto
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">FOTO BUKU</label>
                    <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-text">Format JPG/PNG/WEBP, maksimal 2MB. <?= $id ? 'Kosongkan jika tidak ingin mengganti foto.' : ''; ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">JUDUL BUKU</label>
                    <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?? ''; ?>" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">PENGARANG</label>
                        <input type="text" name="penulis" class="form-control" value="<?= $data['penulis'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">PENERBIT</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= $data['penerbit'] ?? ''; ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">TAHUN TERBIT</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="<?= $data['tahun_terbit'] ?? ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">STOK</label>
                        <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?? '0'; ?>">
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="daftar_buku.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
