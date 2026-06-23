<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION["id_user"];

$query = "SELECT transaksi.*, hewan.jenis_hewan, hewan.jenis_kelamin
          FROM transaksi
          JOIN hewan ON transaksi.id_hewan = hewan.id
          WHERE transaksi.id_user = '$id_user'";

$hasil = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi</title>
</head>
<body>
    <p><a href="index.php">Daftar Hewan</a> | <a href="logout.php">Logout</a></p>
    <h2>Riwayat Transaksi Saya</h2>
    <?php if (isset($_GET["notif"]) && $_GET["notif"] == "beli") { ?>
    <p>Pembelian berhasil dicatat.</p>
    <?php } ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>Hewan</th>
            <th>Jenis Kelamin</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $row["jenis_hewan"]; ?></td>
            <td><?php echo $row["jenis_kelamin"]; ?></td>
            <td><?php echo $row["jumlah"]; ?></td>
            <td>Rp <?php echo number_format($row["harga_total"]); ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>