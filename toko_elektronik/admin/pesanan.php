<?php

include '../config/koneksi.php';

$data=mysqli_query(
$conn,
"SELECT * FROM orders ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Pesanan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f1f5f9;
}

.sidebar{
width:250px;
height:100vh;
position:fixed;
background:#0f172a;
padding:20px;
}

.sidebar h3{
color:white;
}

.menu{
display:block;
padding:12px;
margin-top:10px;
background:#1e293b;
color:white;
text-decoration:none;
border-radius:10px;
}

.content{
margin-left:270px;
padding:30px;
}

</style>

</head>

<body>

<div class="sidebar">

<h3>⚡ RISA JNMX</h3>

<a href="dashboard.php" class="menu">Dashboard</a>
<a href="produk.php" class="menu">Produk</a>
<a href="pesanan.php" class="menu">Pesanan</a>
<a href="laporan_penjualan.php" class="menu">Laporan Penjualan</a>
<a href="laporan_keuntungan.php" class="menu">Laporan Keuntungan</a>
<a href="users.php" class="menu">Kelola User</a>

</div>

<div class="content">

<h2>Data Pesanan</h2>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Tanggal</th>
</tr>

<?php while($o=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $o['id']; ?></td>
<td><?= $o['nama_customer']; ?></td>
<td>Rp <?= number_format($o['total_harga']); ?></td>
<td><?= $o['status']; ?></td>
<td><?= $o['tanggal']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>