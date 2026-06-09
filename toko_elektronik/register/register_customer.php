<!DOCTYPE html>
<html>
<head>
<title>Daftar Customer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f172a,#1d4ed8);
}

.box{
width:400px;
background:white;
padding:30px;
border-radius:15px;
}

</style>

</head>
<body>

<div class="box">

<h3 class="text-center mb-4">
Daftar Customer
</h3>

<form action="proses_register.php" method="POST">

<input
type="text"
name="username"
class="form-control mb-3"
placeholder="Username"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
class="btn btn-success w-100">
Daftar
</button>

</form>

<br>

<a href="../login/login_customer.php">
Sudah punya akun?
</a>

</div>

</body>
</html>