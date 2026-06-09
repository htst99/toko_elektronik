<?php

include '../config/koneksi.php';

$id          = $_POST['id'];
$nama_produk = $_POST['nama_produk'];
$merek       = $_POST['merek'];
$kategori    = $_POST['kategori'];
$harga_beli  = $_POST['harga_beli'];
$harga_jual  = $_POST['harga_jual'];
$stok        = $_POST['stok'];

mysqli_query($conn,

"UPDATE products SET

nama_produk='$nama_produk',
merek='$merek',
kategori='$kategori',
harga_beli='$harga_beli',
harga_jual='$harga_jual',
stok='$stok'

WHERE id='$id'"

);

header("Location:produk.php");