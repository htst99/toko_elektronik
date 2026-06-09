<?php

include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$cek = mysqli_query(
$conn,
"SELECT * FROM customers
WHERE username='$username'"
);

if(mysqli_num_rows($cek)>0){

echo "Username sudah digunakan";
exit;

}

mysqli_query($conn,

"INSERT INTO customers
(username,password)

VALUES

('$username','$password')"

);

header("Location:../login/login_customer.php");