<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Tambah Jabatan</h3>

<form action="/jabatan/store" method="post">

<div class="mb-3">
<label>Nama Jabatan</label>
<input type="text" name="nama_jabatan" class="form-control">
</div>

<button class="btn btn-success">Simpan</button>

</form>

<?= $this->endSection() ?>