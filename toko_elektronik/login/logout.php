<?php
session_start();

// Cek dulu siapa yang sedang login sebelum session-nya dihapus
$role_sebelum_logout = 'customer';

if (isset($_SESSION['role'])) {
    $role_sebelum_logout = $_SESSION['role']; // misalnya 'admin' atau 'kasir'
}

// Proses menghapus semua session (Sesuai Diagram)
$_SESSION = array(); 
session_destroy();   
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout - RISA JNMX</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
    Swal.fire({
        title: '🔒 Berhasil Logout',
        text: 'Sesi Anda telah berakhir. Terima kasih!',
        icon: 'success',
        timer: 1800,
        showConfirmButton: false
    }).then(() => {
        // Logika mengarahkan halaman sesuai Role agar tidak salah kamar
        var role = '<?= $role_sebelum_logout; ?>';
        
        if (role === 'admin' || role === 'kasir') {
            // Jika admin/kasir yang logout, balik ke halaman login user/admin
            window.location.href = 'login_user.php';
        } else {
            // Jika customer yang logout, balik ke halaman utama e-commerce yang keren
            window.location.href = '../index.php';
        }
    });
</script>
</body>
</html>