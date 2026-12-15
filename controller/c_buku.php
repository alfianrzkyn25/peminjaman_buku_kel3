<?php
include_once '../models/m_koneksi.php';

// Folder penyimpanan foto buku (relatif terhadap file ini di /controller/)
$folderUploadFoto = __DIR__ . '/../assets/uploads/buku/';

// --- FUNGSI SIMPAN (TAMBAH/EDIT) ---
if (isset($_POST['simpan'])) {
    $id_buku      = $_POST['id_buku'];
    $judul        = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis      = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit     = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $stok         = mysqli_real_escape_string($conn, $_POST['stok']);

    // --- Proses upload foto (opsional, admin bisa ganti foto) ---
    $namaFotoBaru = null;
    $uploadError  = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];
            $ekstensi = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $ukuranMaks = 2 * 1024 * 1024; // 2MB

            if (!in_array($ekstensi, $ekstensiDiizinkan)) {
                $uploadError = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
            } elseif ($_FILES['foto']['size'] > $ukuranMaks) {
                $uploadError = 'Ukuran foto maksimal 2MB.';
            } else {
                if (!is_dir($folderUploadFoto)) {
                    mkdir($folderUploadFoto, 0755, true);
                }
                $namaFotoBaru = 'buku_' . uniqid() . '.' . $ekstensi;
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $folderUploadFoto . $namaFotoBaru)) {
                    $uploadError = 'Gagal mengunggah foto. Coba lagi.';
                    $namaFotoBaru = null;
                }
            }
        } else {
            $uploadError = 'Terjadi kesalahan saat mengunggah foto.';
        }
    }

    if ($uploadError) {
        echo "<script>alert('" . addslashes($uploadError) . "'); window.history.back();</script>";
        exit();
    }

    if (!empty($id_buku)) {
        $idEsc = mysqli_real_escape_string($conn, $id_buku);

        if ($namaFotoBaru) {
            // Hapus foto lama (jika ada) sebelum menyimpan foto baru
            $resLama = $conn->query("SELECT foto FROM buku WHERE id_buku='$idEsc'");
            if ($rowLama = $resLama->fetch_assoc()) {
                if (!empty($rowLama['foto']) && file_exists($folderUploadFoto . $rowLama['foto'])) {
                    @unlink($folderUploadFoto . $rowLama['foto']);
                }
            }
            $sql = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', 
                    tahun_terbit='$tahun_terbit', stok='$stok', foto='$namaFotoBaru' WHERE id_buku='$idEsc'";
        } else {
            // Tidak upload foto baru, foto lama tetap dipertahankan
            $sql = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', 
                    tahun_terbit='$tahun_terbit', stok='$stok' WHERE id_buku='$idEsc'";
        }
    } else {
        if ($namaFotoBaru) {
            $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok, foto) 
                    VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$stok', '$namaFotoBaru')";
        } else {
            $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) 
                    VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$stok')";
        }
    }

    if ($conn->query($sql)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='../view/daftar_buku.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . addslashes($conn->error) . "');</script>";
    }
    exit();
}

// Logika Hapus
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Hapus file foto fisik (jika ada) sebelum menghapus datanya
    $res = $conn->query("SELECT foto FROM buku WHERE id_buku = '$id'");
    if ($row = $res->fetch_assoc()) {
        if (!empty($row['foto']) && file_exists($folderUploadFoto . $row['foto'])) {
            @unlink($folderUploadFoto . $row['foto']);
        }
    }

    $sql = "DELETE FROM buku WHERE id_buku = '$id'";

    if ($conn->query($sql)) {
        echo "<script>alert('Buku berhasil dihapus'); window.location.href='../view/daftar_buku.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
    exit; // Berhenti di sini agar tidak menjalankan kode di bawahnya
}

?>
