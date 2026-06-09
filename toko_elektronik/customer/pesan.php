<?php

session_start();

include '../config/koneksi.php';

$id=$_GET['id'];

$q=mysqli_query(
$conn,
"SELECT * FROM products
WHERE id='$id'"
);

$p=mysqli_fetch_assoc($q);

?>

<!DOCTYPE html>
<html>
<head>

<title>Pesan Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Pesan Produk</h2>

<form
action="simpan_pesanan.php"
method="POST">

<input
type="hidden"
name="product_id"
value="<?= $p['id']; ?>">

<input
type="hidden"
name="customer_id"
value="<?= $_SESSION['customer_id']; ?>">

<label>Nama</label>

<input
type="text"
name="nama_customer"
class="form-control mb-3"
required>

<label>No HP</label>

<input
type="text"
name="no_hp"
class="form-control mb-3"
required>

<label>Alamat</label>

<textarea
name="alamat"
class="form-control mb-3">
</textarea>

<label>Jumlah</label>

<input
type="number"
name="qty"
class="form-control mb-3"
required>

<button
class="btn btn-success">
Pesan Sekarang
</button>

</form>

</div>

</body>
</html>