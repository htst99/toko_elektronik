<?php

session_start();

include '../config/koneksi.php';

$data=mysqli_query(
$conn,
"SELECT * FROM orders
ORDER BY id DESC"
);

$total_pesanan =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM orders"
)
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Kasir - RISA JNMX</title>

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
margin-bottom:20px;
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

.menu:hover{
background:#2563eb;
color:white;
}

.content{
margin-left:270px;
padding:30px;
}

.card-custom{
border:none;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="sidebar">

<h3>💳 RISA JNMX</h3>

<a href="dashboard.php" class="menu">
Dashboard Kasir
</a>

<a href="../login/logout.php" class="menu">
🚪 Logout
</a>

</div>

<div class="content">

<h2 class="mb-4">
Selamat Datang Kasir
</h2>

<div class="row mb-4">

<div class="col-md-4">

<div class="card card-custom p-4">

<h5>Total Pesanan</h5>

<h2>
<?= $total_pesanan; ?>
</h2>

</div>

</div>

</div>

<div class="card card-custom p-4">

<h3>Daftar Pesanan</h3>

<table class="table table-bordered table-striped mt-3">

<tr>

<th>ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php while($o=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $o['id']; ?></td>

<td><?= $o['nama_customer']; ?></td>

<td>
Rp <?= number_format($o['total_harga']); ?>
</td>

<td>

<?php

if($o['status']=="pending"){
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($o['status']=="dibayar"){
echo "<span class='badge bg-success'>Dibayar</span>";
}
else{
echo $o['status'];
}

?>

</td>

<td>

<a
href="konfirmasi.php?id=<?= $o['id']; ?>"
class="btn btn-primary btn-sm">

Konfirmasi

</a>

<a
href="struk.php?id=<?= $o['id']; ?>"
class="btn btn-success btn-sm">

Cetak Struk

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>