<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Ranking Karyawan</h3>

<table class="table table-bordered">
<tr>
    <th>Ranking</th>
    <th>Nama</th>
    <th>Bagian</th>
    <th>Jabatan</th>
    <th>Total Nilai</th>
</tr>

<?php $no = 1; ?>
<?php foreach($ranking as $r): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $r['nama'] ?></td>
    <td><?= $r['nama_bagian'] ?></td>
    <td><?= $r['nama_jabatan'] ?></td>
    <td><?= $r['total_nilai'] ?></td>
</tr>
<?php endforeach; ?>

</table>

<?= $this->endSection() ?>