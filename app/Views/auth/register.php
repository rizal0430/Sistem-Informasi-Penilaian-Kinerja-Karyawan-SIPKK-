<!DOCTYPE html>
<html>
<head>
<title>Login - SIPKK</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>

body{
background: linear-gradient(135deg,#0d6efd,#6f42c1);
height:100vh;
display:flex;
align-items:center;
justify-content:center;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.logo{
font-size:28px;
font-weight:bold;
color:#0d6efd;
}

</style>

</head>

<body>

<div class="card p-4" style="width:400px">

<div class="text-center mb-3">
<div class="logo">SIPKK</div>
<small>Sistem Penilaian Kinerja Karyawan</small>
</div>

<form action="/register/process" method="post">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<!-- <div class="mb-3">
<label>Role</label>
<select name="role" class="form-control">
<option value="admin">Admin</option>
<option value="user">User</option>
</select>
</div> -->

<button class="btn btn-success w-100">Register</button>

</form>

</div>

</body>
</html>