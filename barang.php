<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>DATA BARANG</h1>
</div>

<div class="container">

    <a href="index.php" class="btn">← Dashboard</a>

    <div class="card">

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Stok</th>
            </tr>

            <?php
            $data = mysqli_query($conn,"SELECT * FROM barang");

            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?= $d['id']; ?></td>
                <td><?= $d['nama_barang']; ?></td>
                <td><?= $d['stok']; ?></td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>