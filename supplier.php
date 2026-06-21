<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Supplier</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
<h1>DATA SUPPLIER</h1>
</div>

<div class="container">

<a href="index.php" class="btn">← Dashboard</a>

<div class="card">

<table>

<tr>
<th>ID</th>
<th>Nama Supplier</th>
<th>Telepon</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM supplier");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $d['id']; ?></td>
<td><?= $d['nama_supplier']; ?></td>
<td><?= $d['telepon']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>