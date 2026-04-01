<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Data Bagian</h3>

<a href="/bagian/create" class="btn btn-primary mb-3">Tambah Bagian</a>

<input type="text" id="filterBagian" class="form-control mb-3" placeholder="Cari bagian...">

<table id="tableBagian" class="table table-bordered">

<thead>
<tr>
<th>No</th>
<th>Nama Bagian</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($bagian as $b): ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $b['nama_bagian'] ?></td>

<td>

<a href="/bagian/show/<?= $b['id'] ?>" class="btn btn-info btn-sm">
Detail
</a>

<a href="/bagian/edit/<?= $b['id'] ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="/bagian/delete/<?= $b['id'] ?>" class="btn btn-danger btn-sm">
Hapus
</a>

</td>

</tr>

<?php endforeach ?>

</tbody>
</table>


<script>
document.getElementById("filterBagian").addEventListener("keyup", function() {

    let input = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableBagian tbody tr");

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