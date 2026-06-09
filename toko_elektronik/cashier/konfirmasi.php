<?php

include '../config/koneksi.php';

$id=$_GET['id'];

mysqli_query(

$conn,

"UPDATE orders
SET status='dikonfirmasi'
WHERE id='$id'"

);

header(
"Location:dashboard.php"
);