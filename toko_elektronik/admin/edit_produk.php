<?php
session_start();
include '../config/koneksi.php';

// Ambil ID produk yang mau diedit
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$p = mysqli_fetch_assoc($query);

// Proses simpan data ketika tombol Update diklik
if (isset($_POST['update'])) {
    $nama_produk = $_POST['nama_produk'];
    $merek       = $_POST['merek'];
    $kategori    = $_POST['kategori'];
    $harga_beli  = $_POST['harga_beli'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];
    
    $foto_name   = $_FILES['foto']['name'];
    $foto_tmp    = $_FILES['foto']['tmp_name'];

    // Jika admin mengupload foto baru
    if (!empty($foto_name)) {
        // Ambil ekstensi filenya (jpg/png)
        $ext = pathinfo($foto_name, PATHINFO_EXTENSION);
        // Buat nama file baru yang unik berdasarkan waktu agar tidak bentrok
        $nama_foto_baru = time() . '_' . strtolower(str_replace(' ', '_', $nama_produk)) . '.' . $ext;
        $folder_tujuan = '../assets/uploads/' . $nama_foto_baru;

        // Pindahkan file asli dari laptop ke folder uploads
        if (move_uploaded_file($foto_tmp, $folder_tujuan)) {
            // Update data ke database beserta nama foto baru
            $update_query = "UPDATE products SET 
                                nama_produk='$nama_produk', 
                                merek='$merek', 
                                kategori='$kategori', 
                                harga_beli='$harga_beli', 
                                harga_jual='$harga_jual', 
                                stok='$stok', 
                                foto='$nama_foto_baru' 
                             WHERE id='$id'";
        }
    } else {
        // Jika admin TIDAK mengupload foto baru (pakai foto lama)
        $update_query = "UPDATE products SET 
                            nama_produk='$nama_produk', 
                            merek='$merek', 
                            kategori='$kategori', 
                            harga_beli='$harga_beli', 
                            harga_jual='$harga_jual', 
                            stok='$stok' 
                         WHERE id='$id'";
    }

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Data produk berhasil diperbarui!'); window.location='produk.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk - RISA JNMX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{ background:#f1f5f9; }
        .sidebar{ width:250px; height:100vh; position:fixed; background:#0f172a; padding:20px; }
        .sidebar h3{ color:white; margin-bottom:20px; }
        .menu{ display:block; padding:12px; margin-top:10px; background:#1e293b; color:white; text-decoration:none; border-radius:10px; }
        .menu:hover{ background:#2563eb; color:white; }
        .content{ margin-left:270px; padding:30px; }
        .card{ border:none; border-radius:15px; box-shadow:0 2px 10px rgba(0,0,0,.1); }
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
        <h2>Edit Produk</h2>
        <hr>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="<?= $p['nama_produk']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Merek</label>
                <input type="text" name="merek" class="form-control" value="<?= $p['merek']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?= $p['kategori']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Beli (Rp)</label>
                <input type="number" name="harga_beli" class="form-control" value="<?= (int)$p['harga_beli']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Jual (Rp)</label>
                <input type="number" name="harga_jual" class="form-control" value="<?= (int)$p['harga_jual']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= $p['stok']; ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Foto Produk Baru (Kosongkan jika tidak diganti)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <?php if(!empty($p['foto'])): ?>
                    <div class="form-text text-muted mt-1">Foto saat ini: <strong><?= $p['foto']; ?></strong></div>
                <?php endif; ?>
            </div>

            <button type="submit" name="update" class="btn btn-primary">Update Data</button>
            <a href="produk.php" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
</div>

</body>
</html>