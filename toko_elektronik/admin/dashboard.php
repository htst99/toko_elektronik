<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location:../index.php");
    exit;
}

include '../config/koneksi.php';

/* TOTAL PRODUK */
$total_produk = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM products")
);

/* TOTAL PESANAN */
$total_pesanan = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM orders")
);

/* TOTAL USER */
$total_user = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM users")
);

/* TOTAL CUSTOMER */
$total_customer = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM customers")
);

/* TOTAL KEUNTUNGAN */
$qUntung = mysqli_query(
    $conn,
    "SELECT SUM(keuntungan) as total
     FROM laporan_keuangan"
);

$untung = mysqli_fetch_assoc($qUntung);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin - RISA JNMX</title>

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
}

.content{
    margin-left:270px;
    padding:30px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="sidebar">

<h3>⚡ RISA JNMX</h3>

<a href="dashboard.php" class="menu">
Dashboard
</a>

<a href="produk.php" class="menu">
Produk
</a>

<a href="pesanan.php" class="menu">
Pesanan
</a>

<a href="laporan_penjualan.php" class="menu">
Laporan Penjualan
</a>

<a href="laporan_keuntungan.php" class="menu">
Laporan Keuntungan
</a>

<a href="users.php" class="menu">
Kelola User
</a>

<a href="../login/logout.php" class="menu">
Logout
</a>

</div>

<div class="content">

<h2>
Selamat Datang,
<?= $_SESSION['nama']; ?>
</h2>

<br>

<div class="row">

<div class="col-md-3 mb-3">

<div class="card p-4">

<h5>Total Produk</h5>

<h2>
<?= $total_produk ?>
</h2>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card p-4">

<h5>Total Pesanan</h5>

<h2>
<?= $total_pesanan ?>
</h2>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card p-4">

<h5>Total User</h5>

<h2>
<?= $total_user ?>
</h2>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card p-4">

<h5>Total Customer</h5>

<h2>
<?= $total_customer ?>
</h2>

</div>

</div>

</div>

<div class="row">

<div class="col-md-6">

<div class="card p-4">

<h4>Total Keuntungan</h4>

<h2>
Rp <?= number_format($untung['total'] ?? 0); ?>
</h2>

</div>

</div>

</div>

</div>

</body>
</html>