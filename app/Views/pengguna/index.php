<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Data Pengguna</h3>

<a href="/pengguna/new" class="btn btn-primary mb-3">Tambah Pengguna</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php foreach($pengguna as $p): ?>

<tr>

<td><?= $p['id'] ?></td>
<td><?= $p['username'] ?></td>
<td><?= $p['role'] ?></td>

<td>

<a href="/pengguna/edit/<?= $p['id'] ?>" class="btn btn-warning btn-sm">Edit</a>

<form action="/pengguna/<?= $p['id'] ?>" method="post" style="display:inline">

<input type="hidden" name="_method" value="DELETE">

<button class="btn btn-danger btn-sm">Delete</button>

</form>

</td>

</tr>

<?php endforeach; ?>

</table>

<?= $this->endSection() ?>