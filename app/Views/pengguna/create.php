<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Tambah Pengguna</h3>

<form action="/pengguna" method="post">

<div class="mb-3">
<input type="text" name="username" class="form-control" placeholder="Username">
</div>

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Password">
</div>

<div class="mb-3">

<select name="role" class="form-control">

<option value="admin">Admin</option>
<option value="user">User</option>

</select>

</div>

<button class="btn btn-success">Simpan</button>

</form>

<?= $this->endSection() ?>