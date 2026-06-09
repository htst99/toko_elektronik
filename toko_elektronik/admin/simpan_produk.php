<?php

include '../config/koneksi.php';

$nama_produk = $_POST['nama_produk'];
$merek       = $_POST['merek'];
$kategori    = $_POST['kategori'];
$harga_beli  = $_POST['harga_beli'];
$harga_jual  = $_POST['harga_jual'];
$stok        = $_POST['stok'];

if($harga_jual <= $harga_beli){

die(
"Harga jual harus lebih besar dari harga beli"
);

}

$foto = $_FILES['foto']['name'];

$tmp  = $_FILES['foto']['tmp_name'];

move_uploaded_file(
$tmp,
"../assets/uploads/".$foto
);

mysqli_query($conn,

"INSERT INTO products
(
nama_produk,
merek,
kategori,
harga_beli,
harga_jual,
stok,
foto
)

VALUES
(
'$nama_produk',
'$merek',
'$kategori',
'$harga_beli',
'$harga_jual',
'$stok',
'$foto'
)"

);

header("Location:produk.php");