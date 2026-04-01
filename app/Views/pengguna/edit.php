<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Edit Pengguna</h3>

<form action="/pengguna/<?= $pengguna['id'] ?>" method="post">

<input type="hidden" name="_method" value="PUT">

<div class="mb-3">

<input type="text" name="username"
value="<?= $pengguna['username'] ?>"
class="form-control">

</div>

<div class="mb-3">

<select name="role" class="form-control">

<option value="admin">Admin</option>
<option value="user">User</option>

</select>

</div>

<button class="btn btn-primary">Update</button>

</form>

<?= $this->endSection() ?>