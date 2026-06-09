<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "toko_elektronik"
);

if (!$conn) {
    die("Koneksi database gagal");
}