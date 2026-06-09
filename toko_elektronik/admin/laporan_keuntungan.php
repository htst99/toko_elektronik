<?php

include '../config/koneksi.php';

// --- 1. QUERY UNTUK KOTAK RINGKASAN (CARD) ---
// Total Hari Ini (Menggunakan DATE(o.tanggal) agar jam/menit tidak mengganggu)
$q_hari = mysqli_query($conn, "SELECT SUM(od.subtotal - (p.harga_beli * od.qty)) AS untung FROM orders o JOIN order_details od ON o.id = od.order_id JOIN products p ON od.product_id = p.id WHERE DATE(o.tanggal) = CURDATE()");
$r_hari = mysqli_fetch_assoc($q_hari);
$total_hari = $r_hari['untung'] ?? 0;

// Total Minggu Ini
$q_minggu = mysqli_query($conn, "SELECT SUM(od.subtotal - (p.harga_beli * od.qty)) AS untung FROM orders o JOIN order_details od ON o.id = od.order_id JOIN products p ON od.product_id = p.id WHERE DATE(o.tanggal) >= DATE_SUB(CURDATE(), INTERVAL 1 WEEK)");
$r_minggu = mysqli_fetch_assoc($q_minggu);
$total_minggu = $r_minggu['untung'] ?? 0;

// Total Bulan Ini
$q_bulan = mysqli_query($conn, "SELECT SUM(od.subtotal - (p.harga_beli * od.qty)) AS untung FROM orders o JOIN order_details od ON o.id = od.order_id JOIN products p ON od.product_id = p.id WHERE MONTH(o.tanggal) = MONTH(CURDATE()) AND YEAR(o.tanggal) = YEAR(CURDATE())");
$r_bulan = mysqli_fetch_assoc($q_bulan);
$total_bulan = $r_bulan['untung'] ?? 0;

// Total Tahun Ini
$q_tahun = mysqli_query($conn, "SELECT SUM(od.subtotal - (p.harga_beli * od.qty)) AS untung FROM orders o JOIN order_details od ON o.id = od.order_id JOIN products p ON od.product_id = p.id WHERE YEAR(o.tanggal) = YEAR(CURDATE())");
$r_tahun = mysqli_fetch_assoc($q_tahun);
$total_tahun = $r_tahun['untung'] ?? 0;


// --- 2. QUERY UNTUK TABEL (MENAMPILKAN SEMUA DATA UTUH) ---
$data = mysqli_query(
    $conn,
    "SELECT 
        o.id AS order_id, 
        o.tanggal,
        SUM(od.subtotal) AS pendapatan,
        SUM(od.subtotal - (p.harga_beli * od.qty)) AS keuntungan
     FROM orders o
     JOIN order_details od ON o.id = od.order_id
     JOIN products p ON od.product_id = p.id
     GROUP BY o.id
     ORDER BY o.id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan Keuntungan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f1f5f9;}

.sidebar{
width:250px;
height:100vh;
position:fixed;
background:#0f172a;
padding:20px;
}

.sidebar h3{color:white;}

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

/* Style Kotak Ringkasan */
.card-custom {
background: #1e293b;
color: white;
border: none;
border-radius: 12px;
padding: 20px;
}
.card-custom h6 {
color: #94a3b8;
font-size: 14px;
margin-bottom: 8px;
}
.card-custom h3 {
font-weight: bold;
margin: 0;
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

<h2>Laporan Keuntungan</h2>

<div class="row g-3 mt-2 mb-4">
    <div class="col-md-3">
        <div class="card-custom">
            <h6>📅 Hari Ini</h6>
            <h3>Rp <?= number_format($total_hari, 0, ',', '.'); ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom">
            <h6>📅 Minggu Ini</h6>
            <h3>Rp <?= number_format($total_minggu, 0, ',', '.'); ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom">
            <h6>📅 Bulan Ini</h6>
            <h3>Rp <?= number_format($total_bulan, 0, ',', '.'); ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom">
            <h6>📅 Tahun Ini</h6>
            <h3>Rp <?= number_format($total_tahun, 0, ',', '.'); ?></h3>
        </div>
    </div>
</div>

<table class="table table-bordered table-striped bg-white">
<thead class="table-dark">
<tr>
<th>No</th>
<th>ID Order</th>
<th>Pendapatan</th>
<th>Keuntungan</th>
<th>Tanggal</th>
</tr>
</thead>
<tbody>

<?php 
$no = 1;
if(mysqli_num_rows($data) > 0) {
    while($k = mysqli_fetch_assoc($data)){ 
    ?>
    <tr>
    <td><?= $no++; ?></td>
    <td>#<?= $k['order_id']; ?></td>
    <td>Rp <?= number_format($k['pendapatan'], 0, ',', '.'); ?></td>
    <td>Rp <?= number_format($k['keuntungan'], 0, ',', '.'); ?></td>
    <td><?= date('d-m-Y', strtotime($k['tanggal'])); ?></td>
    </tr>
    <?php 
    } 
} else {
    echo "<tr><td colspan='5' class='text-center text-muted py-3'>Belum ada data transaksi masuk.</td></tr>";
}
?>

</tbody>
</table>

</div>

</body>
</html>