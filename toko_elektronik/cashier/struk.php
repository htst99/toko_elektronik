<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$order = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM orders
WHERE id='$id'"
)
);

date_default_timezone_set('Asia/Jakarta');

?>

<!DOCTYPE html>
<html>
<head>

<title>Struk Pembayaran</title>

<style>

body{
font-family:Arial, sans-serif;
background:#f1f5f9;
padding:20px;
}

.struk{

max-width:500px;
margin:auto;

background:white;

padding:30px;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.2);

border-top:8px solid #2563eb;
}

.logo{

font-size:32px;
font-weight:bold;
color:#2563eb;

text-align:center;
}

.nama-toko{

font-size:22px;
font-weight:bold;
text-align:center;

margin-top:10px;

color:#0f172a;
}

.alamat{

text-align:center;
color:#64748b;
margin-bottom:20px;
}

.judul{

text-align:center;

background:#2563eb;

color:white;

padding:10px;

border-radius:10px;

font-weight:bold;

margin-bottom:20px;
}

.info{
margin-bottom:10px;
}

.label{
font-weight:bold;
}

.total{

background:#dcfce7;

padding:15px;

border-radius:10px;

margin-top:20px;

font-size:22px;

font-weight:bold;

color:#166534;
}

.status{

background:#dbeafe;

padding:10px;

border-radius:10px;

margin-top:15px;

font-weight:bold;

color:#1d4ed8;
}

.footer{

text-align:center;

margin-top:30px;

color:#475569;
}

.terima{

font-size:18px;

font-weight:bold;

color:#16a34a;
}

.print-btn{

margin-top:20px;

width:100%;

background:#2563eb;

color:white;

border:none;

padding:12px;

border-radius:10px;

cursor:pointer;

font-size:16px;
}

.print-btn:hover{

background:#1d4ed8;
}

@media print{

.print-btn{
display:none;
}

body{
background:white;
}

}

</style>

</head>

<body>

<div class="struk">

<div class="logo">
⚡
</div>

<div class="nama-toko">
RISA JNMX
</div>

<div class="alamat">
Toko Elektronik Modern & Terpercaya
</div>

<div class="judul">
STRUK PEMBAYARAN
</div>

<div class="info">
<span class="label">No Pesanan :</span>
<?= $order['id']; ?>
</div>

<div class="info">
<span class="label">Nama Customer :</span>
<?= $order['nama_customer']; ?>
</div>

<div class="info">
<span class="label">No HP :</span>
<?= $order['no_hp']; ?>
</div>

<div class="info">
<span class="label">Alamat :</span>
<?= $order['alamat']; ?>
</div>

<div class="info">
<span class="label">Tanggal :</span>
<?= date('d F Y'); ?>
</div>

<div class="info">
<span class="label">Jam :</span>
<?= date('H:i:s'); ?>
 WIB
</div>

<div class="total">
Total Bayar :
Rp <?= number_format($order['total_harga']); ?>
</div>

<div class="status">
Status :
<?= strtoupper($order['status']); ?>
</div>

<div class="footer">

<p class="terima">
✓ TERIMA KASIH
</p>

<p>
Terima kasih telah berbelanja di
<b>RISA JNMX</b>
</p>

<p>
Semoga hari Anda menyenangkan 😊
</p>

</div>

<button
class="print-btn"
onclick="window.print()">

🖨 Cetak Struk

</button>

</div>

</body>
</html>