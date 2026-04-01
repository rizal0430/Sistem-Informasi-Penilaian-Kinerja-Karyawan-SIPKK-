<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Edit Nilai</h3>

<form action="/nilai/update/<?= $karyawan_id ?>" method="post">

<div class="mb-3">
<label>Kinerja</label>
<input type="number" name="nilai_kinerja" class="form-control" value="<?= $kinerja ?>">
</div>

<div class="mb-3">
<label>Disiplin</label>
<input type="number" name="nilai_disiplin" class="form-control" value="<?= $disiplin ?>">
</div>

<div class="mb-3">
<label>Kehadiran</label>
<input type="number" name="nilai_kehadiran" class="form-control" value="<?= $kehadiran ?>">
</div>

<button class="btn btn-primary">Update</button>

</form>

<?= $this->endSection() ?>