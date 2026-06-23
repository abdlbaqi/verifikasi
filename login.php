<?php
session_start();
include "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = md5($_POST["password"]);

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email = '$email' AND password = '$password'");

    if (mysqli_num_rows($query) == 1) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION["id_user"] = $data["id"];
        $_SESSION["nama"] = $data["nama"];
        header("Location: index.php?notif=login");
        exit;
    } else {
        $pesan = "Email atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login Pembeli</h2>
    <?php if (isset($_GET["notif"]) && $_GET["notif"] == "daftar") { ?>
    <p>Daftar berhasil, silakan login.</p>
    <?php } ?>
    <?php if ($pesan != "") { echo "<p>$pesan</p>"; } ?>
    <form method="POST" action="">
        Email: <br>
        <input type="email" name="email" required><br><br>
        Password: <br>
        <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
</body>
</html>