<?php
session_start();

// Cek apakah aksi logout
if (isset($_GET['aksi']) && $_GET['aksi'] == 'logout') {

    // Hapus session
    session_unset();
    session_destroy();

    // Redirect
    header('Location: ../view/login.php?status=logout_sukses');
    exit();
}

// fallback 
header('Location: ../view/login.php');
exit();
?>