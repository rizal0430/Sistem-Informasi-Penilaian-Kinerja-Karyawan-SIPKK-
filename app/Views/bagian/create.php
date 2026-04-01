<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Tambah Bagian</h3>

<form action="/bagian/store" method="post">

<div class="mb-3">
<label>Nama Bagian</label>

<input type="text" name="nama_bagian" class="form-control">
</div>

<button class="btn btn-success">
Simpan
</button>

</form>

<?= $this->endSection() ?>