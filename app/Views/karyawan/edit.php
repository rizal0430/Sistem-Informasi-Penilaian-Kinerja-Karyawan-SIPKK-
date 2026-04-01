<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Edit Karyawan</h3>

<form action="/karyawan/update/<?= $karyawan['id'] ?>" method="post">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $karyawan['nama'] ?>">
</div>

<div class="mb-3">
<label>Bagian</label>

<select name="bagian_id" class="form-control">

<?php foreach($bagian as $b): ?>

<option value="<?= $b['id'] ?>"
<?= $karyawan['bagian_id']==$b['id']?'selected':'' ?>>

<?= $b['nama_bagian'] ?>

</option>

<?php endforeach ?>

</select>

</div>

<div class="mb-3">
<label>Jabatan</label>

<select name="jabatan_id" class="form-control">

<?php foreach($jabatan as $j): ?>

<option value="<?= $j['id'] ?>"
<?= $karyawan['jabatan_id']==$j['id']?'selected':'' ?>>

<?= $j['nama_jabatan'] ?>

</option>

<?php endforeach ?>

</select>

</div>

<button class="btn btn-primary">Update</button>

</form>

<?= $this->endSection() ?>