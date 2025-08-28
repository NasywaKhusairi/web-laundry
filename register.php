<?php 
session_start();
include 'config/koneksi.php';

$errors = [];

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm  = mysqli_real_escape_string($conn, $_POST['confirm']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']); 

    // Validasi
    if (empty($nama) || empty($email) || empty($password) || empty($confirm) || empty($role)) {
        $errors[] = "Semua field wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid!";
    } elseif ($password !== $confirm) {
        $errors[] = "Password tidak cocok!";
    } else {
        // Cek email sudah terdaftar
        $cek = mysqli_query($conn, "SELECT * FROM tb_user WHERE email = '$email'");
        if (mysqli_num_rows($cek) > 0) {
            $errors[] = "Email sudah digunakan!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO tb_user (nama, email, password, role) 
                      VALUES ('$nama', '$email', '$hash', '$role')";
            mysqli_query($conn, $query);
            $_SESSION['sukses'] = "Registrasi berhasil, silakan login!";
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi - Laundry Nasywa</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">

            <!-- Welcome Section -->
            <div class="welcome-text">Welcome!</div>
    <div class="brand-name">Laundry Nasywa</div>


            <h2>Form Registrasi</h2>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
                </div>
            <?php endif; ?>

            <form action="" method="post">
                <input type="text" name="nama" placeholder="Nama lengkap" required>
                <input type="email" name="email" placeholder="Email aktif" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm" placeholder="Konfirmasi Password" required>

                <select name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>

                <button type="submit" name="register">Daftar</button>
            </form>

            <p class="switch-link">Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>
    </div>
</body>
</html>
