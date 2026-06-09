<?php

session_start();

include '../config/koneksi.php';

$username=$_POST['username'];
$password=$_POST['password'];

$q=mysqli_query($conn,

"SELECT * FROM customers

WHERE username='$username'

AND password='$password'"

);

$data=mysqli_fetch_assoc($q);

if($data){

$_SESSION['customer_id']=$data['id'];
$_SESSION['customer_username']=$data['username'];

header(
"Location:../customer/dashboard.php"
);

}else{

echo "Login gagal";

}