<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Barang Masuk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>BARANG MASUK</h1>
</div>

<div class="container">

    <a href="index.php" class="btn">← Dashboard</a>

    <div class="card">

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>

            <?php
            $data = mysqli_query($conn,"SELECT * FROM barang_masuk");

            while($d = mysqli_fetch_array($data)){
            ?>

            <tr>
                <td><?= $d['id']; ?></td>
                <td><?= $d['nama_barang']; ?></td>
                <td><?= $d['jumlah']; ?></td>
                <td><?= $d['tanggal']; ?></td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>