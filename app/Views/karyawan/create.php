<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Tambah Karyawan</h3>

<form action="/karyawan/store" method="post">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control">
</div>

<div class="mb-3">
<label>Bagian</label>
<select name="bagian_id" class="form-control">

<?php foreach($bagian as $b): ?>

<option value="<?= $b['id'] ?>"><?= $b['nama_bagian'] ?></option>

<?php endforeach ?>

</select>
</div>

<div class="mb-3">
<label>Jabatan</label>
<select name="jabatan_id" class="form-control">

<?php foreach($jabatan as $j): ?>

<option value="<?= $j['id'] ?>"><?= $j['nama_jabatan'] ?></option>

<?php endforeach ?>

</select>
</div>

<button class="btn btn-success">Simpan</button>

</form>

<?= $this->endSection() ?>