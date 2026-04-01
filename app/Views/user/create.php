<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container">

<div class="card shadow">

<div class="card-header bg-success text-white">
Tambah Pengguna
</div>

<div class="card-body">

<form action="/user/store" method="post">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Role</label>

<select name="role" class="form-select">

<option value="admin">Admin</option>
<option value="penilai">Penilai</option>
<option value="pimpinan">Pimpinan</option>

</select>

</div>

<button class="btn btn-success">
<i class="fa fa-save"></i> Simpan
</button>

<a href="/user" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

<?= $this->endSection() ?>