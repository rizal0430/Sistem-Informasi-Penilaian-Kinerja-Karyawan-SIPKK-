<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIPKK</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
    font-family: 'Poppins', sans-serif;
    background:#f4f6f9;
}
.sidebar-menu a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:8px 0;
    text-decoration:none;
    color:white;
    font-size:16px;
}

.sidebar-menu a:hover{
    opacity:0.8;
}

.sidebar-menu span{
    width:20px;
    text-align:center;
}

.sidebar{
    width:240px;
    min-height:100vh;
    background:linear-gradient(180deg,#1e293b,#0f172a);
}

.sidebar h4{
    font-weight:600;
}

.sidebar a{
    text-decoration:none;
    color:#cbd5e1;
    display:block;
    padding:10px 12px;
    border-radius:6px;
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

.content{
    min-height:100vh;
}

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
}

.footer{
    background:white;
    padding:10px;
    text-align:center;
    border-top:1px solid #eee;
    margin-top:20px;
}

</style>

</head>

<body>

<div class="d-flex">

<!-- SIDEBAR -->
<div class="sidebar text-white p-3">

    <h4 class="mb-1">SIPKK</h4>
    <small class="text-secondary">
        <?= session()->get('username') ?> 
        (<?= session()->get('role') ?>)
    </small>

    <hr class="text-secondary">

    <a href="/dashboard">
        <i class="fa fa-home me-2"></i> Dashboard
    </a>

    <?php if(session()->get('role') == 'admin'): ?>

        <a href="/karyawan">
            <i class="fa fa-users me-2"></i> Karyawan
        </a>

        <a href="/bagian">
            <i class="fa fa-building me-2"></i> Bagian
        </a>

        <a href="/jabatan">
            <i class="fa fa-briefcase me-2"></i> Jabatan
        </a>

    <?php endif; ?>

    <a href="/nilai">
        <i class="fa fa-chart-bar me-2"></i> Penilaian
    </a>

    <a href="/ranking">
        <i class="fa fa-trophy me-2"></i> Ranking
    </a>

    <hr class="text-secondary">

    <a href="/logout" class="text-danger">
        <i class="fa fa-sign-out-alt me-2"></i> Logout
    </a>

</div>


<!-- CONTENT -->
<div class="content p-4 w-100">

    <div class="card p-4">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        © <?= date('Y') ?> SIPKK - Sistem Informasi Penilaian Kinerja Karyawan
    </div>

</div>

</div>

</body>
</html>