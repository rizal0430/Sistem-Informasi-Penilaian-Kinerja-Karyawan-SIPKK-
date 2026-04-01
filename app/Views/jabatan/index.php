<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Data Jabatan</h3>

<a href="/jabatan/create" class="btn btn-primary mb-3">Tambah Jabatan</a>

<input type="text" id="filterJabatan" class="form-control mb-3" placeholder="Cari jabatan...">

<table id="tableJabatan" class="table table-bordered">

<thead>
<tr>
<th>No</th>
<th>Nama Jabatan</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($jabatan as $j): ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $j['nama_jabatan'] ?></td>

<td>

<a href="/jabatan/show/<?= $j['id'] ?>" class="btn btn-info btn-sm">Detail</a>

<a href="/jabatan/edit/<?= $j['id'] ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="/jabatan/delete/<?= $j['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>

</td>

</tr>

<?php endforeach ?>

</tbody>

</table>

<script>
document.getElementById("filterJabatan").addEventListener("keyup", function(){

    let input = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableJabatan tbody tr");

    rows.forEach(function(row){

        let text = row.innerText.toLowerCase();

        if(text.includes(input)){
            row.style.display = "";
        }else{
            row.style.display = "none";
        }

    });

});
</script>

<?= $this->endSection() ?>