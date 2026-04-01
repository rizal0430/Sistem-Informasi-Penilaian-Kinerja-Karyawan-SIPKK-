<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Edit Bagian</h3>

<form action="/bagian/update/<?= $bagian['id'] ?>" method="post">

<div class="mb-3">
<label>Nama Bagian</label>

<input type="text"
name="nama_bagian"
class="form-control"
value="<?= $bagian['nama_bagian'] ?>">

</div>

<button class="btn btn-primary">Update</button>

</form>

<?= $this->endSection() ?>