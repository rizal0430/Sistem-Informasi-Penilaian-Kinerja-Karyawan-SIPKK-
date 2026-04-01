<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Detail Karyawan</h3>

<?php if($karyawan): ?>

<table class="table table-bordered">
<tr>
    <th>Nama</th>
    <td><?= $karyawan['nama'] ?></td>
</tr>

<tr>
    <th>Bagian</th>
    <td><?= $karyawan['nama_bagian'] ?></td>
</tr>

<tr>
    <th>Jabatan</th>
    <td><?= $karyawan['nama_jabatan'] ?></td>
</tr>
</table>

<?php else: ?>

<p>Data tidak ditemukan</p>

<?php endif; ?>

<a href="/karyawan" class="btn btn-primary">Kembali</a>

<?= $this->endSection() ?>