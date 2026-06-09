<!DOCTYPE html>
<html>
<head>

<title>Tambah Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Tambah Produk</h2>

<form
action="simpan_produk.php"
method="POST"
enctype="multipart/form-data">

<label>Nama Produk</label>

<input
type="text"
name="nama_produk"
class="form-control mb-3"
required>

<label>Merek</label>

<input
type="text"
name="merek"
class="form-control mb-3"
required>

<label>Kategori</label>

<input
type="text"
name="kategori"
class="form-control mb-3"
required>

<label>Harga Beli</label>

<input
type="number"
name="harga_beli"
class="form-control mb-3"
required>

<label>Harga Jual</label>

<input
type="number"
name="harga_jual"
class="form-control mb-3"
required>

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control mb-3"
required>

<label>Foto Produk</label>

<input
type="file"
name="foto"
class="form-control mb-3"
required>

<button
class="btn btn-success">

Simpan Produk

</button>

</form>

</div>

</body>
</html>