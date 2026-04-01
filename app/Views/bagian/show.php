<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2>Detail Bagian</h2>

<?php if($bagian): ?>

ID : <?= $bagian['id'] ?><br>
Nama Bagian : <?= $bagian['nama_bagian'] ?><br><br>

<a href="/bagian" class="btn btn-secondary">Kembali</a>

<?php else: ?>

<div class="alert alert-danger">
Data tidak ditemukan
</div>

<a href="/bagian" class="btn btn-secondary">Kembali</a>

<?php endif; ?>

<?= $this->endSection() ?>