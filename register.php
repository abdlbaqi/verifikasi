<?php
session_start();
include "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Email sudah dipakai, coba email lain.";
    } else {
        $password_hash = md5($password);
        $simpan = mysqli_query($koneksi, "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password_hash')");
        if ($simpan) {
            header("Location: login.php?notif=daftar");
            exit;
        } else {
            $pesan = "Gagal daftar, coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun</title>
</head>
<body>
    <h2>Daftar Akun Pembeli</h2>
    <?php if ($pesan != "") { echo "<p>$pesan</p>"; } ?>
    <form method="POST" action="">
        Nama: <br>
        <input type="text" name="nama" required><br><br>
        Email: <br>
        <input type="email" name="email" required><br><br>
        Password: <br>
        <input type="password" name="password" required><br><br>
        <input type="submit" value="Daftar">
    </form>
    <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
</body>
</html>