<!DOCTYPE html>
<html>
<head>
<title>Login User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#0f172a;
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
RISA JNMX
</h3>

<form action="proses_login_user.php" method="POST">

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
class="btn btn-primary w-100">
Login
</button>

</form>

</div>

</body>
</html>