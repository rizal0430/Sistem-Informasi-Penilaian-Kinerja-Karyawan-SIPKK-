<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<h3>Dashboard</h3>

<div class="row">

<div class="col-md-4">
<div class="card bg-primary text-white">
<div class="card-body">

Total Karyawan

<h2><?= $karyawan ?></h2>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-success text-white">
<div class="card-body">

Total Bagian

<h2><?= $bagian ?></h2>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-warning text-white">
<div class="card-body">

Total Jabatan

<h2><?= $jabatan ?></h2>

</div>
</div>
</div>

</div>

<?= $this->endSection() ?>