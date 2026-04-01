<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container">

<div class="card shadow">

<div class="card-header bg-warning">
Edit Pengguna
</div>

<div class="card-body">

<form action="/user/update/<?= $user['id'] ?>" method="post">

<div class="mb-3">
<label class="form-label">Username</label>

<input type="text"
name="username"
value="<?= $user['username'] ?>"
class="form-control">

</div>

<div class="mb-3">
<label>Password (kosongkan jika tidak diubah)</label>

<input type="password"
name="password"
class="form-control">

</div>

<div class="mb-3">
<label>Role</label>

<select name="role" class="form-select">

<option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
<option value="penilai" <?= $user['role']=='penilai'?'selected':'' ?>>Penilai</option>
<option value="pimpinan" <?= $user['role']=='pimpinan'?'selected':'' ?>>Pimpinan</option>

</select>

</div>

<button class="btn btn-success">
Update
</button>

<a href="/user" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

<?= $this->endSection() ?>