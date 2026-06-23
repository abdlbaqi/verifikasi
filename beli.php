<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

$id_hewan = $_GET["id"];
$cek = mysqli_query($koneksi, "SELECT * FROM hewan WHERE id = '$id_hewan'");
$hewan = mysqli_fetch_assoc($cek);

if (!$hewan) {
    echo "Hewan tidak ditemukan.";
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jumlah = (int)$_POST["jumlah"];

    if ($jumlah < 1) {
        $pesan = "Jumlah tidak valid.";
    } else {
        $id_user = $_SESSION["id_user"];
        $harga_total = $jumlah * $hewan["harga"];

        mysqli_query($koneksi, "INSERT INTO transaksi (id_user, id_hewan, jumlah, harga_total) VALUES ('$id_user', '$id_hewan', '$jumlah', '$harga_total')");

        header("Location: riwayat.php?notif=beli");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Beli Hewan</title>
</head>
<body>
    <h2>Beli <?php echo $hewan["jenis_hewan"]; ?></h2>
    <p>Jenis Kelamin: <?php echo $hewan["jenis_kelamin"]; ?></p>
    <p>Harga: Rp <?php echo number_format($hewan["harga"]); ?></p>

    <?php if ($pesan != "") { echo "<p>$pesan</p>"; } ?>

    <form method="POST" action="">
        Jumlah: <input type="number" name="jumlah" min="1" required>
        <br><br>
        <input type="submit" value="Beli Sekarang">
    </form>
    <p><a href="index.php">Kembali ke daftar hewan</a></p>
</body>
</html>