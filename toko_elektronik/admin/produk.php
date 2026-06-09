<?php
session_start();
include '../config/koneksi.php';

$data = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Produk - RISA JNMX</title>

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

.card{
border:none;
border-radius:15px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
}

/* Style tambahan agar gambar seragam dan tidak melar */
.img-product {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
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
<a href="../login/logout.php" class="menu">Logout</a>

</div>

<div class="content">

<div class="card p-4">

<h2>Data Produk</h2>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="tambah_produk.php" class="btn btn-primary">
        + Tambah Produk
    </a>
</div>

<table class="table table-bordered table-striped align-middle">
<thead class="table-dark">
<tr>
    <th width="5%">No</th>
    <th width="12%">Foto</th>
    <th>Nama</th>
    <th>Merek</th>
    <th>Kategori</th>
    <th>Harga Beli</th>
    <th>Harga Jual</th>
    <th width="8%">Stok</th>
    <th width="15%">Aksi</th>
</tr>
</thead>
<tbody>

<?php
$no = 1;
if(mysqli_num_rows($data) > 0) {
    while($p = mysqli_fetch_assoc($data)){
    ?>
    <tr>
        <td class="text-center"><?= $no++; ?></td>
        
        <td class="text-center">
            <?php 
            $path_gambar = '../assets/uploads/' . $p['foto'];
            if(!empty($p['foto']) && file_exists($path_gambar)): 
            ?>
                <img src="<?= $path_gambar; ?>" class="img-product" alt="<?= $p['nama_produk']; ?>">
            <?php else: ?>
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center m-auto img-product" style="font-size: 20px; font-weight: bold;">
                    <?= strtoupper(substr($p['nama_produk'], 0, 1)); ?>
                </div>
            <?php endif; ?>
        </td>

        <td><strong><?= $p['nama_produk']; ?></strong></td>
        <td><?= $p['merek']; ?></td>
        <td><span class="badge bg-info text-dark"><?= $p['kategori']; ?></span></td>
        <td>Rp <?= number_format($p['harga_beli'], 0, ',', '.'); ?></td>
        <td>Rp <?= number_format($p['harga_jual'], 0, ',', '.'); ?></td>
        <td class="text-center"><?= $p['stok']; ?></td>

        <td>
            <a href="edit_produk.php?id=<?= $p['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus_produk.php?id=<?= $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk <?= $p['nama_produk']; ?>?')">Hapus</a>
        </td>
    </tr>
    <?php 
    } 
} else {
    echo "<tr><td colspan='9' class='text-center text-muted py-3'>Belum ada data produk tersedia.</td></tr>";
}
?>

</tbody>
</table>

</div>

</div>

</body>
</html>