<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Data Pengguna</h3>

<a href="/user/create" class="btn btn-primary mb-3">
Tambah Pengguna
</a>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Username</th>
<th>password</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php $no=1; foreach($user as $u): ?>

<tr>

<td><?= $no++ ?></td>
<td><?= $u['username'] ?></td>
<td><?= $u['password'] ?></td>
<td><?= $u['role'] ?></td>

<td>

<a href="/user/edit/<?= $u['id'] ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="/user/delete/<?= $u['id'] ?>" class="btn btn-danger btn-sm">
Hapus
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

<?= $this->endSection() ?>