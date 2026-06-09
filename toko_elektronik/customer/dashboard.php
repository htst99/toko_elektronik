<?php

session_start();

include '../config/koneksi.php';

if(!isset($_SESSION['customer_id'])){

header("Location:../login/login_customer.php");
exit;

}

$produk=mysqli_query(
$conn,
"SELECT * FROM products"
);

$total_pesanan = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM orders
WHERE customer_id='".$_SESSION['customer_id']."'"
)
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Customer - RISA JNMX</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f1f5f9;
margin:0;
}

.sidebar{
width:250px;
height:100vh;
position:fixed;
background:#0f172a;
padding:20px;
left:0;
top:0;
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

.card img{
height:200px;
object-fit:cover;
}

.notif{
background:red;
color:white;
padding:2px 8px;
border-radius:20px;
font-size:12px;
float:right;
}

.welcome{
background:white;
padding:15px;
border-radius:10px;
margin-bottom:20px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<div class="sidebar">

<div class="sidebar">

<h3>⚡ RISA JNMX</h3>

<a href="dashboard.php" class="menu">
📦 Daftar Produk
</a>

<a href="pesanan_saya.php" class="menu">
🔔 Pesanan Saya
</a>

<a href="../login/logout.php" class="menu">
🚪 Logout
</a>

</div>

<span class="notif">
<?= $total_pesanan; ?>
</span>

</a>

<a href="../login/logout.php" class="menu">
🚪 Logout
</a>

</div>

<div class="content">

<div class="welcome">

<h4>
Selamat Datang,
<?= $_SESSION['customer_username']; ?>
</h4>

</div>

<h3 class="mb-4">
Daftar Produk
</h3>

<div class="row">

<?php while($p=mysqli_fetch_assoc($produk)){ ?>

<div class="col-md-3">

<div class="card mb-4 shadow">

<img
src="../assets/uploads/<?= $p['foto']; ?>"
class="card-img-top">

<div class="card-body">

<h5>
<?= $p['nama_produk']; ?>
</h5>

<p>
Rp <?= number_format($p['harga_jual']); ?>
</p>

<p>
Stok :
<?= $p['stok']; ?>
</p>

<a
href="pesan.php?id=<?= $p['id']; ?>"
class="btn btn-success w-100">

Pesan

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>