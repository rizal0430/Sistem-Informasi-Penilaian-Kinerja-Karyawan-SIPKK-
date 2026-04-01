<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Detail Jabatan</h3>

ID : <?= $jabatan['id'] ?><br>
Nama Jabatan : <?= $jabatan['nama_jabatan'] ?><br><br>

<a href="/jabatan" class="btn btn-secondary">Kembali</a>

<?= $this->endSection() ?>