<?php

session_start();
include '../config/koneksi.php';

$data = mysqli_query(
$conn,
"SELECT *
FROM orders
WHERE customer_id='".$_SESSION['customer_id']."'
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Pesanan Saya - RISA JNMX</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f1f5f9;
}

.header{
background:#0f172a;
color:white;
padding:15px;
margin-bottom:30px;
}

.struk{
border-radius:15px;
overflow:hidden;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.struk-header{
background:#16a34a;
color:white;
padding:15px;
text-align:center;
font-size:20px;
font-weight:bold;
}

.struk-body{
background:white;
padding:20px;
}

.total{
font-size:24px;
font-weight:bold;
color:#16a34a;
}

.footer-struk{
text-align:center;
padding:15px;
background:#f8fafc;
color:#64748b;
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

</style>

</head>

<body>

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

<div class="content">

<div class="header">

<h2>📦 Pesanan Saya</h2>

</div>

<div class="container">

<?php while($o=mysqli_fetch_assoc($data)){ ?>

<div class="struk mb-4">

<div class="struk-header">

⚡ RISA JNMX

<br>

STRUK PEMBELIAN

</div>

<div class="struk-body">

<p>
<b>No Pesanan :</b>
<?= $o['id']; ?>
</p>

<p>
<b>Nama Customer :</b>
<?= $o['nama_customer']; ?>
</p>

<p>
<b>Status :</b>

<?php

if($o['status']=="pending"){

echo "<span class='badge bg-warning'>Pending</span>";

}
elseif($o['status']=="dikonfirmasi"){

echo "<span class='badge bg-primary'>Dikonfirmasi Kasir</span>";

}
elseif($o['status']=="selesai"){

echo "<span class='badge bg-success'>Selesai</span>";

}
else{

echo "<span class='badge bg-secondary'>".$o['status']."</span>";

}

?>

</p>

<p>
<b>Tanggal :</b>
<?= date('d-m-Y H:i', strtotime($o['tanggal'])); ?>
</p>

<hr>

<p class="total">

Total Bayar :

Rp <?= number_format($o['total_harga']); ?>

</p>

</div>

<div class="footer-struk">

Terima kasih telah berbelanja di
<b>RISA JNMX</b>

</div>

</div>

<?php if($o['status']=='dikonfirmasi'){ ?>

<div class="card mb-4">

<div class="card-body">

<form
action="terima_barang.php"
method="POST">

<input
type="hidden"
name="id"
value="<?= $o['id']; ?>">

<div class="form-check">

<input
class="form-check-input"
type="checkbox"
required>

<label
class="form-check-label">

Saya sudah menerima barang yang dipesan

</label>

</div>

<button
type="submit"
class="btn btn-success mt-3">

Konfirmasi Barang Diterima

</button>

</form>

</div>

</div>

<?php } ?>

<?php if($o['status']=='selesai'){ ?>

<div class="alert alert-success mb-4">

✅ Barang telah diterima dan pesanan selesai.

</div>

</div>

<?php } ?>

<?php } ?>

</div>

</body>
</html>

