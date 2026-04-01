<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SIPKK</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#f1f5f9;
}

/* SIDEBAR */

.sidebar{
    width:250px;
    min-height:100vh;
    background:linear-gradient(180deg,#0f172a,#1e293b);
    color:white;
}

.sidebar h4{
    font-weight:600;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    color:#cbd5e1;
    text-decoration:none;
    padding:10px 15px;
    border-radius:8px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#334155;
    color:white;
}

.sidebar .active{
    background:#3b82f6;
    color:white;
}

/* PROFILE */

.profile img{
    border:3px solid #3b82f6;
}

/* CONTENT */

.content{
    min-height:100vh;
    background:#f1f5f9;
}

/* CARD */

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

/* FOOTER */

.footer{
    background:white;
    padding:12px;
    text-align:center;
    border-top:1px solid #e2e8f0;
    margin-top:30px;
    font-size:14px;
    color:#64748b;
}

</style>

</head>

<body>

<div class="d-flex">

<!-- SIDEBAR -->
<div class="sidebar p-3">

<h4 class="text-center mb-4">SIPKK</h4>

<!-- PROFILE -->
<div class="profile text-center mb-4">

<?php
$foto = session()->get('foto');
$nama = session()->get('username');

if($foto){
    $avatar = "/uploads/".$foto;
}else{
    $avatar = "https://ui-avatars.com/api/?name=".urlencode($nama)."&background=3b82f6&color=fff&size=128";
}
?>

<img src="<?= $avatar ?>"
width="70"
class="rounded-circle mb-2"
style="object-fit:cover;">

<div>
<b><?= session()->get('username') ?></b>
</div>

<small class="text-info">
<?= session()->get('role') ?>
</small>

</div>

<hr>

<a href="/dashboard">
<i class="fa-solid fa-house"></i> Dashboard
</a>

<?php if(session()->get('role') == 'admin'): ?>

<a href="/karyawan">
<i class="fa-solid fa-user-tie"></i> Karyawan
</a>

<a href="/bagian">
<i class="fa-solid fa-building"></i> Bagian
</a>

<a href="/jabatan">
<i class="fa-solid fa-briefcase"></i> Jabatan
</a>

<a href="/user">
<i class="fa-solid fa-users"></i> Pengguna
</a>

<?php endif; ?>

<a href="/nilai">
<i class="fa-solid fa-chart-column"></i> Penilaian
</a>

<a href="/ranking">
<i class="fa-solid fa-trophy"></i> Ranking
</a>

<a href="/profil">
<i class="fa-solid fa-user"></i> Profil Saya
</a>

<hr>

<a href="/logout" class="text-danger">
<i class="fa-solid fa-right-from-bracket"></i> Logout
</a>

</div>


<!-- CONTENT -->
<div class="content flex-grow-1 p-4">

<?= $this->renderSection('content') ?>

<!-- FOOTER -->
<div class="footer">
Sistem Informasi Penilaian Kinerja Karyawan (SIPKK) © <?= date('Y') ?>
</div>

</div>

</div>

</body>
</html>