<?php

include '../config/koneksi.php';

$id=$_GET['id'];

$order=mysqli_fetch_assoc(

mysqli_query(
$conn,
"SELECT * FROM orders
WHERE id='$id'"
)

);

mysqli_query(

$conn,

"UPDATE orders
SET status='dibayar'
WHERE id='$id'"

);

$detail=mysqli_query(

$conn,

"SELECT * FROM order_details
WHERE order_id='$id'"

);

while($d=mysqli_fetch_assoc($detail)){

mysqli_query(

$conn,

"UPDATE products

SET stok=stok-'{$d['qty']}'

WHERE id='{$d['product_id']}'"

);

}

$detail=mysqli_query(

$conn,

"SELECT od.*,
p.harga_beli

FROM order_details od

JOIN products p

ON od.product_id=p.id

WHERE od.order_id='$id'"

);

$total_modal=0;
$total_jual=0;

while($d=mysqli_fetch_assoc($detail)){

$total_modal +=
$d['harga_beli']
*
$d['qty'];

$total_jual +=
$d['subtotal'];

}

$keuntungan=
$total_jual-$total_modal;

mysqli_query(

$conn,

"INSERT INTO laporan_keuangan(

order_id,
pendapatan,
modal,
keuntungan

)

VALUES(

'$id',
'$total_jual',
'$total_modal',
'$keuntungan'

)"

);