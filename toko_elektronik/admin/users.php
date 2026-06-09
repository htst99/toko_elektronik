<?php

include '../config/koneksi.php';

$data=mysqli_query(
$conn,
"SELECT * FROM users"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Kelola User - RISA JNMX</title>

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

</style>

</head>

<body>

<div class="sidebar">

<h3>⚡ RISA JNMX</h3>

<a href="dashboard.php" class="menu">
Dashboard
</a>

<a href="produk.php" class="menu">
Produk
</a>

<a href="pesanan.php" class="menu">
Pesanan
</a>

<a href="laporan_penjualan.php" class="menu">
Laporan Penjualan
</a>

<a href="laporan_keuntungan.php" class="menu">
Laporan Keuntungan
</a>

<a href="users.php" class="menu">
Kelola User
</a>

<a href="../login/logout.php" class="menu">
Logout
</a>

</div>

<div class="content">

<div class="card p-4">

<h2>Kelola User</h2>

<a
href="tambah_user.php"
class="btn btn-primary mb-3">

Tambah User

</a>

<table class="table table-bordered table-striped">

<tr>

<th>ID</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>

</tr>

<?php while($u=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $u['id']; ?></td>
<td><?= $u['nama']; ?></td>
<td><?= $u['username']; ?></td>
<td><?= $u['role']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>