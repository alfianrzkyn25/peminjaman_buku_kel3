<?php
session_start();
include_once '../models/m_login.php';
include_once '../models/m_koneksi.php';
// Pastikan $conn sudah di-include di sini atau dari file koneksi

$user = new m_login();

try {
    // ================= REGISTER =================
    if (isset($_POST['register'])) {
        $reg_username = trim($_POST['register_username']);
        $reg_email    = trim($_POST['register_email']);
        $reg_password = $_POST['register_password'];

        if ($reg_username === '' || $reg_email === '' || $reg_password === '') {
            echo "<script>
                alert('Semua kolom registrasi wajib diisi!');
                window.location.href='../view/login.php';
              </script>";
            exit();
        }

        $usernameEsc = mysqli_real_escape_string($conn, $reg_username);
        $emailEsc    = mysqli_real_escape_string($conn, $reg_email);

        $cek = mysqli_query($conn, "SELECT id_anggota FROM anggota WHERE username = '$usernameEsc' OR email = '$emailEsc'");

        if (mysqli_num_rows($cek) > 0) {
            echo "<script>
                alert('Username atau email sudah digunakan!');
                window.location.href='../view/login.php';
              </script>";
            exit();
        }

        $passwordHash = password_hash($reg_password, PASSWORD_DEFAULT);
        // nis wajib diisi & unik di database, form register tidak menyediakannya
        // jadi kita buat placeholder unik otomatis
        $nisPlaceholder = 'REG' . time() . rand(10, 99);

        $sqlRegister = "INSERT INTO anggota (username, nis, kelas, alamat, email, telepon, password, role)
                        VALUES ('$usernameEsc', '$nisPlaceholder', '-', '-', '$emailEsc', '-', '$passwordHash', 'user')";

        if (mysqli_query($conn, $sqlRegister)) {
            echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location.href='../view/login.php';
              </script>";
        } else {
            echo "<script>
                alert('Registrasi gagal: " . addslashes(mysqli_error($conn)) . "');
                window.location.href='../view/login.php';
              </script>";
        }
        exit();
    }

    // ================= LOGIN =================
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($_POST['login'])) {
        $result = $user->login_user($username, $password, $conn);

        if ($result) {
            // Simpan data ke session biar gak ilang pas pindah halaman
            $_SESSION['user'] = $result['username'];
            $_SESSION['role'] = $result['role'];
            $_SESSION['id_anggota'] = $result['id_anggota'];

            if ($result['role'] === 'admin') {
                echo "<script>
            alert('login berhasil');
          </script>";
          header("Location: ../view/dashboard.php");
            } elseif ($result['role'] === 'user') {
                header("Location: ../view/dashboard_user.php");
            } else {
                echo "<script>
            alert('Username atau Password Salah!');
            window.location.href='../view/login.php';
          </script>";
            }
            exit(); 
        } else {
          echo "<script>
            alert('Username atau Password Salah!');
            window.location.href='../view/login.php';
          </script>";
        }
    }
} catch (Exception $te) {
    echo "Error: " . $te->getMessage();
}
?>