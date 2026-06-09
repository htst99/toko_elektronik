<?php
session_start();
include '../config/koneksi.php';

// Mengaktifkan pelaporan error agar kalau ada yang salah, muncul teksnya di layar (tidak putih polos)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek apakah data form benar-benar masuk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form input (Gunakan operator ?? untuk mencegah error jika input kosong)
    $nama    = isset($_POST['nama']) ? mysqli_real_escape_string($conn, $_POST['nama']) : 'Pelanggan';
    $no_hp   = isset($_POST['no_hp']) ? mysqli_real_escape_string($conn, $_POST['no_hp']) : '-';
    $alamat  = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '-';
    $jumlah  = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;
    
    // Keamanan ekstra: Jika jumlah diisi 0 atau minus, bulatkan ke 1
    if($jumlah <= 0) { $jumlah = 1; }

    // Ambil ID Produk. Jika dari form pesan.php tidak mengirimkan product_id, 
    // kita ambil ID produk paling terakhir di database secara otomatis agar tidak error.
    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        $product_id = $_POST['product_id'];
    } else {
        $query_backup = mysqli_query($conn, "SELECT id FROM products ORDER BY id DESC LIMIT 1");
        $backup = mysqli_fetch_assoc($query_backup);
        $product_id = $backup['id'] ?? 1;
    }

    $tanggal = date('Y-m-d H:i:s');

    // 1. Ambil detail produk untuk menghitung harga total
    $q_prod = mysqli_query($conn, "SELECT nama_produk, harga_jual FROM products WHERE id = '$product_id'");
    $prod   = mysqli_fetch_assoc($q_prod);
    
    $nama_produk = $prod['nama_produk'] ?? 'Produk Elektronik';
    $harga       = $prod['harga_jual'] ?? 0;
    $total_harga = $harga * $jumlah;

    // 2. Simpan ke tabel orders
    $insert_order = mysqli_query($conn, "INSERT INTO orders (total_harga, tanggal) VALUES ('$total_harga', '$tanggal')");
    
    if ($insert_order) {
        $order_id = mysqli_insert_id($conn);
        
        // Simpan ke tabel order_details
        mysqli_query($conn, "INSERT INTO order_details (order_id, product_id, qty, harga) VALUES ('$order_id', '$product_id', '$jumlah', '$harga')");

        // ==========================================
        // SILAKAN UBAH NOMOR WHATSAPP KAMU DI SINI!
        // ==========================================
        $nomor_wa = "6282262533720"; // <- Ganti pakai nomor WA kamu (awali angka 62)

        // Template pesan otomatis text WhatsApp
        $pesan_wa = "Halo Admin RISA JNMX, saya telah melakukan pemesanan barang.\n\n"
                  . "*Detail Pesanan*:\n"
                  . "• ID Order : #" . $order_id . "\n"
                  . "• Nama Pembeli : " . $nama . "\n"
                  . "• No. HP : " . $no_hp . "\n"
                  . "• Produk : " . $nama_produk . "\n"
                  . "• Jumlah : " . $jumlah . " unit\n"
                  . "• Total Bayar : Rp " . number_format($total_harga, 0, ',', '.') . "\n"
                  . "• Alamat Kirim : " . $alamat . "\n\n"
                  . "Mohon segera diproses, terima kasih!";

        $url_wa = "https://api.whatsapp.com/send?phone=" . $nomor_wa . "&text=" . urlencode($pesan_wa);
        ?>
        
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Pesanan Sukses</title>
            <!-- Load SweetAlert2 via CDN Resmi -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body style="background-color: #f1f5f9;">

        <script>
            // Tampilan Pop-up penolong jika SweetAlert berhasil di-load
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: '🎉 Pesanan Berhasil!',
                    html: '<p class="text-muted">Pesanan Anda telah sukses masuk ke sistem.</p>' +
                          '<div class="card p-3 bg-light border-0 text-start mb-3" style="font-size: 14px;">' +
                          '<strong>ID Order:</strong> #<?= $order_id; ?><br>' +
                          '<strong>Total Bayar:</strong> Rp <?= number_format($total_harga, 0, ',', '.'); ?>' +
                          '</div>' +
                          '<p class="fw-bold text-success" style="font-size: 14px;">Klik tombol di bawah untuk langsung chat dan konfirmasi ke WhatsApp Admin!</p>',
                    icon: 'success',
                    showConfirmButton: true,
                    confirmButtonText: '🟢 Hubungi WhatsApp Admin',
                    confirmButtonColor: '#25D366',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Membuka link chat WhatsApp otomatis
                        window.open('<?= $url_wa; ?>', '_blank');
                        // Redirect kembali ke dashboard customer setelahnya
                        window.location.href = 'dashboard.php';
                    }
                });
            });
        </script>

        </body>
        </html>
        
        <?php
    } else {
        echo "Error Database: " . mysqli_error($conn);
    }
} else {
    // Jika file ini diakses langsung tanpa lewat form pesan.php, kembalikan ke dashboard
    header("Location: dashboard.php");
    exit();
}
?>