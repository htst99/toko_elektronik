<!DOCTYPE html>
<html>
<head>

<title>Tambah User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Tambah User</h2>

<form
action="simpan_user.php"
method="POST">

<input
type="text"
name="nama"
placeholder="Nama Lengkap"
class="form-control mb-3">

<input
type="text"
name="username"
placeholder="Username"
class="form-control mb-3">

<input
type="password"
name="password"
placeholder="Password"
class="form-control mb-3">

<select
name="role"
class="form-control mb-3">

<option value="admin">
Admin
</option>

<option value="cashier">
Cashier
</option>

</select>

<button
class="btn btn-success">

Simpan

</button>

</form>

</div>

</body>
</html>