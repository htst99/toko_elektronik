<?php

include '../config/koneksi.php';

$id = $_POST['id'];

mysqli_query(
$conn,
"UPDATE orders
SET status='selesai'
WHERE id='$id'"
);

header("Location: pesanan_saya.php");
exit;

?>