<?php
// Toolbar pencarian katalog. Butuh: $q (kata kunci), $jumlah (hasil), $totalBuku (semua buku)
?>
<form method="get" role="search" class="row g-2 mb-2">
    <div class="col-12 col-md-8 col-lg-6">
        <label for="q" class="visually-hidden">Cari buku</label>
        <input type="search" id="q" name="q" class="form-control" value="<?= htmlspecialchars($q); ?>"
               placeholder="Cari judul, penulis, atau penerbit" autocomplete="off">
    </div>
    <div class="col-auto"><button type="submit" class="btn btn-primary">Cari</button></div>
    <?php if ($q !== ''): ?>
        <div class="col-auto"><a href="?" class="btn btn-outline-secondary">Reset pencarian</a></div>
    <?php endif; ?>
</form>
<p class="text-muted small mb-3" role="status">
    <?php if ($q !== ''): ?>
        Menampilkan <?= $jumlah; ?> dari <?= $totalBuku; ?> buku untuk &ldquo;<?= htmlspecialchars($q); ?>&rdquo;
    <?php else: ?>
        <?= $totalBuku; ?> buku, diurutkan menurut judul
    <?php endif; ?>
</p>
