<?php
// Navbar bersama admin & peminjam. Set $nav_aktif sebelum include: dashboard | buku | peminjaman | pengembalian | denda
$admin = ($_SESSION['role'] ?? '') === 'admin';
$menu = $admin
    ? ['dashboard' => ['dashboard.php', 'Dashboard'], 'buku' => ['daftar_buku.php', 'Daftar buku'],
       'peminjaman' => ['peminjaman.php', 'Peminjaman'], 'pengembalian' => ['daftar_pengembalian.php', 'Pengembalian'],
       'denda' => ['denda.php', 'Denda']]
    : ['dashboard' => ['dashboard_user.php', 'Dashboard'], 'buku' => ['daftar_buku_user.php', 'Daftar buku'],
       'peminjaman' => ['peminjaman_user.php', 'Peminjaman'], 'pengembalian' => ['pengembalian_user.php', 'Pengembalian'],
       'denda' => ['denda_user.php', 'Denda']];
$nav_aktif = $nav_aktif ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top" aria-label="Menu utama">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $menu['dashboard'][0]; ?>">PERPUS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($menu as $kunci => [$href, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $kunci === $nav_aktif ? ' active' : ''; ?>" href="<?= $href; ?>"<?= $kunci === $nav_aktif ? ' aria-current="page"' : ''; ?>><?= $label; ?></a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item">
                    <!-- Tanpa JS, link ini langsung logout; dengan JS, dialog konfirmasi muncul dulu -->
                    <a class="nav-link" href="../controller/c_logout.php?aksi=logout" data-bs-toggle="modal" data-bs-target="#modalLogout">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="modal fade" id="modalLogout" tabindex="-1" role="alertdialog" aria-labelledby="judulLogout" aria-describedby="isiLogout" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="judulLogout">Keluar dari akun?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="isiLogout">
                Anda masuk sebagai <strong><?= htmlspecialchars($_SESSION['user'] ?? ''); ?></strong>.
                Setelah keluar, Anda perlu login lagi untuk membuka perpustakaan.
            </div>
            <div class="modal-footer flex-column-reverse flex-sm-row">
                <button type="button" class="btn btn-outline-secondary w-100 w-sm-auto" id="batalLogout" data-bs-dismiss="modal">Tetap di sini</button>
                <a href="../controller/c_logout.php?aksi=logout" class="btn btn-primary">Keluar dari akun</a>
            </div>
        </div>
    </div>
</div>
<script>
// Fokus awal ke pilihan aman ("Tetap di sini"), bukan ke tombol keluar
document.getElementById('modalLogout').addEventListener('shown.bs.modal', function () {
    document.getElementById('batalLogout').focus();
});
</script>
