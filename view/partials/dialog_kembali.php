<?php
// Dialog "Kembalikan buku", dipakai halaman Peminjaman admin dan peminjam.
// Pemicu: <button data-bs-toggle="modal" data-bs-target="#modalKembali" data-id="..." data-judul="...">
include_once __DIR__ . '/../../controller/c_kembali.php';
$aksiKembali = '../controller/' . (($_SESSION['role'] ?? '') === 'admin' ? 'c_pengembalian.php' : 'c_pengembalian_user.php');
?>
<div class="modal fade" id="modalKembali" tabindex="-1" aria-labelledby="judulKembali" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="<?= $aksiKembali; ?>">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="judulKembali">Kembalikan buku</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_transaksi" id="idKembali">
                    <p class="mb-3">Buku: <strong id="judulBukuKembali"></strong></p>
                    <fieldset class="mb-3">
                        <legend class="form-label small fw-bold text-uppercase fs-6">Kondisi buku</legend>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kondisi" id="k_baik" value="baik" checked>
                            <label class="form-check-label" for="k_baik">Baik <span class="text-muted">(tanpa denda tambahan)</span></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kondisi" id="k_rusak" value="rusak">
                            <label class="form-check-label" for="k_rusak">Rusak <span class="text-muted">(+<?= rupiah(DENDA_KONDISI['rusak']); ?>)</span></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kondisi" id="k_hilang" value="hilang" aria-describedby="info_hilang">
                            <label class="form-check-label" for="k_hilang">Hilang <span class="text-muted">(+<?= rupiah(DENDA_KONDISI['hilang']); ?>)</span></label>
                        </div>
                        <div class="form-text" id="info_hilang">Buku hilang tidak kembali ke stok. Terlambat dikenai <?= rupiah(DENDA_TERLAMBAT_PER_HARI); ?> per hari. Tanggal kembali dicatat hari ini.</div>
                    </fieldset>
                    <label for="catatan_kembali" class="form-label small fw-bold text-uppercase">Catatan (opsional)</label>
                    <input type="text" class="form-control" id="catatan_kembali" name="catatan" placeholder="Contoh: sampul sobek">
                </div>
                <div class="modal-footer flex-column-reverse flex-sm-row">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="proses_kembali" class="btn btn-primary">Kembalikan buku</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.getElementById('modalKembali').addEventListener('show.bs.modal', function (e) {
    var t = e.relatedTarget;
    document.getElementById('idKembali').value = t.dataset.id;
    document.getElementById('judulBukuKembali').textContent = t.dataset.judul;
    document.getElementById('k_baik').checked = true;
});
</script>
