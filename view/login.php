<?php
// include_once '../models/m_koneksi.php';
// if ($conn->connect_error) {
//     die("Koneksi gagal: " . $conn->connect_error);
// }

session_start();

// // ================= REGISTER =================
// function registerUser($conn, $username, $email, $password) {
//     $username = $conn->real_escape_string($username);
//     $email = $conn->real_escape_string($email);
//     $passwordHash = password_hash($password, PASSWORD_DEFAULT);

//     $cek = $conn->query("SELECT * FROM anggota WHERE username='$username' OR email='$email'");
//     if ($cek->num_rows > 0) {
//         return "Username atau email sudah digunakan!";
//     }

//     $sql = "INSERT INTO anggota (username, email, password, role)
//             VALUES ('$username', '$email', '$passwordHash', 'user')";

// }

// // ================= LOGIN =================
// function loginUser($conn, $username, $password) {
//     $username = $conn->real_escape_string($username);

//     $sql = "SELECT * FROM anggota WHERE username='$username'";
//     $result = $conn->query($sql);

//     if ($result->num_rows == 0) {
//         return "Username tidak ditemukan!";
//     }

//     $user = $result->fetch_assoc();

//     if (!password_verify($password, $user['password'])) {
//         return "Password salah!";
//     }

//     $_SESSION['user'] = $user['username'];
//     $_SESSION['role'] = $user['role'];

//     if ($user['role'] == 'admin') {
//         header("Location: dashboard_admin.php");
//     } else {
//         header("Location: dashboard.php");
//     }
//     exit();
// }

// // ================= PROSES =================
// $login_error = "";
// $register_error = "";
// $register_success = "";

// // REGISTER
// if (isset($_POST['register_username'])) {
//     $result = registerUser(
//         $conn,
//         $_POST['register_username'],
//         $_POST['register_email'],
//         $_POST['register_password']
//     );

//     if ($result === "success") {
//         $register_success = "Registrasi berhasil! Silakan login.";
//     } else {
//         $register_error = $result;
//     }
// }

// // LOGIN
// if (isset($_POST['login_username'])) {
//     $result = loginUser(
//         $conn,
//         $_POST['login_username'],
//         $_POST['login_password']
//     );

//     if ($result) {
//         $login_error = $result;
//     }
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login/Signup Form</title>
    <link rel="stylesheet" href="../assets/warna.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .error-msg { color: red; text-align: center; margin-bottom: 10px; }
        .success-msg { color: green; text-align: center; margin-bottom: 10px; }
    </style>
</head>

<body>
<div class="container">

    <div class="form-box login">
        <!-- FIX: action ke login.php -->
        <form action="../controller/c_auth.php" method="POST"> 
            <h1>Login</h1>
            
            <?php $status = $_GET['status'] ?? ''; ?>
            <?php if ($status === 'harus_login'): ?>
                <p class="error-msg" role="alert">Silakan login dulu untuk membuka halaman tadi.</p>
            <?php elseif ($status === 'logout_sukses'): ?>
                <p class="success-msg" role="status">Anda sudah keluar dari akun.</p>
            <?php endif; ?>

            <?php //if ($register_success): ?>
                <p class="success-msg"><?php //echo $register_success; ?></p>
            <?php //endif; ?>

            <div class="input-box">
                <input type="text" placeholder="username" name="username" required> 
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input type="password" placeholder="Password" name="password" required> 
                <i class='bx bxs-lock-alt'></i>
            </div>

            <div class="forgot-link">
                <a href="#">Lupa Password?</a>
            </div>

            <button type="submit" class="btn" name="login">Login</button>

            <p>hubungi kami di bawah ini jika ada laporan bug😃</p>

            <div class="social-icons">
                <a href="#"><i class='bx bxl-gmail'></i></a>
                <a href="#"><i class='bx bxl-whatsapp'></i></a>
                <a href="#"><i class='bx bxl-instagram'></i></a>
            </div>
        </form>
    </div>
    
    <div class="form-box register">
        <form action="../controller/c_auth.php" method="POST">
            <h1>Registration</h1>

            <?php //if ($register_error): ?>
                <p class="error-msg"><?php //echo $register_error; ?></p>
            <?php //endif; ?>
            
            <div class="input-box">
                <input type="text" placeholder="username" name="register_username" required>
                <i class='bx bxs-user'></i>
            </div>

            <div class="input-box">
                <input type="email" placeholder="Email" name="register_email" required>
                <i class='bx bxs-envelope'></i>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Password" name="register_password" required>
                <i class='bx bxs-lock-alt'></i>
            </div>

            <button type="submit" class="btn" name="register">Register</button>
        </form>
    </div>

    <div class="toggle-box">
        <div class="toggle-panel toggle-left">
            <h1>welcome</h1>
            <p>belum punya akun?</p>
            <button class="btn register-btn">Register</button>
        </div>

        <div class="toggle-panel toggle-right">
            <h1>selamat datang kembali!</h1>
            <p>udah punya akun?</p>
            <button class="btn login-btn">Login</button>
        </div>
    </div>

</div>

<script src="login_from.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>