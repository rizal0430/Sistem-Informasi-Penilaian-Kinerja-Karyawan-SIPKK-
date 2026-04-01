<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row">

<!-- PROFIL CARD -->
<div class="col-md-4">

<div class="card text-center p-4">

<?php
$foto = session()->get('foto');
$nama = session()->get('username');

if($foto){
    $avatar = "/uploads/".$foto;
}else{
    $avatar = "https://ui-avatars.com/api/?name=".urlencode($nama)."&background=3b82f6&color=fff&size=200";
}
?>

<img src="<?= $avatar ?>"
width="120"
height="120"
class="rounded-circle mx-auto mb-3"
style="object-fit:cover;">

<h4><?= session()->get('username') ?></h4>
<p class="text-muted"><?= session()->get('role') ?></p>

<form action="/profil/uploadfoto" method="post" enctype="multipart/form-data">

<input type="file" name="foto" class="form-control mb-2">

<button class="btn btn-primary w-100">
Upload Foto
</button>

</form>

</div>

</div>


<!-- DATA USER -->
<div class="col-md-8">

<div class="card p-4">

<h4 class="mb-4">Informasi Akun</h4>

<table class="table">

<tr>
<td width="200">Username</td>
<td><?= session()->get('username') ?></td>
</tr>

<tr>
<td>Role</td>
<td><?= session()->get('role') ?></td>
</tr>

<tr>
<td>Status</td>
<td><span class="badge bg-success">Aktif</span></td>
</tr>

<tr>
<td>Bergabung</td>
<td><?= date('d M Y') ?></td>
</tr>

</table>

<hr>

<h5>Ganti Password</h5>

<form action="/profil/password" method="post">

<div class="mb-2">
<input type="password" name="password" class="form-control" placeholder="Password baru">
</div>

<button class="btn btn-warning">
Update Password
</button>

</form>

</div>

</div>

</div>

<?= $this->endSection() ?>