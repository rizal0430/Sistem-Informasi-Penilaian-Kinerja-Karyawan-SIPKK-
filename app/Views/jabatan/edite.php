<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Edit Jabatan</h3>

<form action="/jabatan/update/<?= $jabatan['id'] ?>" method="post">

<div class="mb-3">

<label>Nama Jabatan</label>

<input type="text"
name="nama_jabatan"
class="form-control"
value="<?= $jabatan['nama_jabatan'] ?>">

</div>

<button class="btn btn-primary">Update</button>

</form>

<?= $this->endSection() ?>