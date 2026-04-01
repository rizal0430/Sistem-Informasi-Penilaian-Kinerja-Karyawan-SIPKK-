<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Data Karyawan</h3>

<a href="/karyawan/create" class="btn btn-primary mb-3">Tambah Karyawan</a>

 <div>
        <a href="/karyawan/exportExcel" class="btn btn-success">Export Excel</a>
        <a href="/karyawan/exportPdf" class="btn btn-danger">Export PDF</a>
    </div>

<input type="text" id="filterKaryawan" class="form-control mb-3" placeholder="Cari nama, bagian, jabatan...">

<table id="tableKaryawan" class="table table-bordered">

<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Bagian</th>
<th>Jabatan</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no = 1; ?>
<?php foreach($karyawan as $k): ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $k['nama'] ?></td>
<td><?= $k['nama_bagian'] ?></td>
<td><?= $k['nama_jabatan'] ?></td>

<td>
<a href="/karyawan/show/<?= $k['id'] ?>" class="btn btn-info btn-sm">Detail</a>
<a href="/karyawan/edit/<?= $k['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="/karyawan/delete/<?= $k['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>

</tr>

<?php endforeach ?>

</tbody>
</table>

<script>
document.getElementById("filterKaryawan").addEventListener("keyup", function() {

    var input = this.value.toLowerCase();
    var rows = document.querySelectorAll("#tableKaryawan tbody tr");

    rows.forEach(function(row) {

        var nama = row.children[1].innerText.toLowerCase();
        var bagian = row.children[2].innerText.toLowerCase();
        var jabatan = row.children[3].innerText.toLowerCase();

        if (nama.includes(input) || bagian.includes(input) || jabatan.includes(input)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }

    });

});
</script>

<?= $this->endSection() ?>