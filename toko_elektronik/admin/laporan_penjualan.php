<?php

include '../config/koneksi.php';

// QUERY UTAMA: Menggabungkan tabel orders, order_details, dan products
$query = "SELECT 
            o.id AS order_id,
            o.nama_customer,
            o.total_harga,
            o.tanggal,
            p.nama_produk,
            od.qty,
            od.harga AS harga_satuan
          FROM orders o
          JOIN order_details od ON o.id = od.order_id
          JOIN products p ON od.product_id = p.id
          ORDER BY o.id DESC";

$data = mysqli_query($conn, $query);

// Mengelompokkan hasil query berdasarkan ID Order
$orders = [];
while ($row = mysqli_fetch_assoc($data)) {
    $orders[$row['order_id']]['info'] = [
        'nama_customer' => $row['nama_customer'],
        'total_harga' => $row['total_harga'],
        'tanggal' => $row['tanggal']
    ];
    $orders[$row['order_id']]['items'][] = [
        'nama_produk' => $row['nama_produk'],
        'qty' => $row['qty'],
        'harga_satuan' => $row['harga_satuan']
    ];
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan Penjualan</title>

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

.product-detail-box {
    background: #f8fafc;
    padding: 8px 12px;
    border-radius: 6px;
    margin-bottom: 4px;
    font-size: 14px;
    border-left: 3px solid #3b82f6;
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

<h2>Laporan Penjualan</h2>

<table class="table table-bordered table-striped bg-white mt-3">
<thead class="table-dark">
<tr>
    <th width="5%">No</th>
    <th width="10%">ID Order</th>
    <th width="15%">Customer</th>
    <th width="45%">Rincian Produk Yang Dibeli</th>
    <th width="12%">Total Bayar</th>
    <th width="13%">Tanggal</th>
</tr>
</thead>
<tbody>

<?php 
$no = 1;
if(!empty($orders)) {
    foreach($orders as $order_id => $order_data){ 
        $info = $order_data['info'];
        $items = $order_data['items'];
    ?>
    <tr>
        <td class="text-center"><?= $no++; ?></td>
        <td><strong>#<?= $order_id; ?></strong></td>
        <td><?= !empty($info['nama_customer']) ? $info['nama_customer'] : 'Pelanggan Umum'; ?></td>
        
        <td>
            <?php foreach($items as $item) { ?>
                <div class="product-detail-box">
                    <strong><?= $item['nama_produk']; ?> (<?= $item['qty']; ?> unit)</strong> <br>
                    <span class="text-muted">
                        Harga Satuan: Rp <?= number_format($item['harga_satuan'], 0, ',', '.'); ?>
                    </span>
                </div>
            <?php } ?>
        </td>
        
        <td><strong>Rp <?= number_format($info['total_harga'], 0, ',', '.'); ?></strong></td>
        
        <td><?= date('d-m-Y H:i', strtotime($info['tanggal'])); ?></td>
    </tr>
    <?php 
    } 
} else {
    echo "<tr><td colspan='6' class='text-center text-muted py-3'>Belum ada data transaksi penjualan.</td></tr>";
}
?>

</tbody>
</table>

</div>

</body>
</html>