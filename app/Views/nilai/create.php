<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Input Nilai</h3>

<form method="post" action="/nilai/simpan">

<select name="karyawan_id" class="form-control mb-2">
<?php foreach($karyawan as $k): ?>
<option value="<?= $k['id'] ?>"><?= $k['nama'] ?></option>
<?php endforeach; ?>
</select>

<input type="number" name="nilai_kinerja" class="form-control mb-2" placeholder="Nilai Kinerja">

<input type="number" name="nilai_disiplin" class="form-control mb-2" placeholder="Nilai Disiplin">

<input type="number" name="nilai_kehadiran" class="form-control mb-2" placeholder="Nilai Kehadiran">

<button class="btn btn-success">Simpan</button>

</form>

<?= $this->endSection() ?>