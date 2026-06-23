<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

$hasil = mysqli_query($koneksi, "SELECT * FROM hewan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Hewan</title>
</head>
<body>
    <p>Halo, <?php echo $_SESSION["nama"]; ?> | <a href="riwayat.php">Riwayat Transaksi</a> | <a href="logout.php">Logout</a></p>
    <h2>Daftar Hewan</h2>
    <?php if (isset($_GET["notif"]) && $_GET["notif"] == "login") { ?>
    <p>Login berhasil, selamat berbelanja.</p>
    <?php } ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>Jenis Hewan</th>
            <th>Jenis Kelamin</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $row["jenis_hewan"]; ?></td>
            <td><?php echo $row["jenis_kelamin"]; ?></td>
            <td><?php echo number_format($row["harga"]); ?></td>
            <td>
                <a href="beli.php?id=<?php echo $row["id"]; ?>">Beli</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>