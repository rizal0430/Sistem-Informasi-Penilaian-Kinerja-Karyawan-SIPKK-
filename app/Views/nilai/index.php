<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Data Nilai</h3>

<div class="d-flex justify-content-between mb-3">

    <div>
        <?php if(session()->get('role') == 'admin'): ?>
            <a href="/nilai/create" class="btn btn-primary">Tambah Nilai</a>
        <?php endif; ?>
    </div>

    <div>
        <a href="/nilai/exportExcel" class="btn btn-success">Export Excel</a>
        <a href="/nilai/exportPdf" class="btn btn-danger">Export PDF</a>
    </div>

</div>

<input type="text" id="filterNilai" class="form-control mb-3" placeholder="Cari data nilai...">


<table id="tableNilai" class="table table-bordered">

<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Bagian</th>
    <th>Jabatan</th>
    <th>Kinerja</th>
    <th>Disiplin</th>
    <th>Kehadiran</th>
    
</tr>
</thead>

<tbody>

<?php $no=1; foreach($nilai as $p): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $p['nama'] ?></td>
    <td><?= $p['bagian'] ?></td>
    <td><?= $p['jabatan'] ?></td>
    <td><?= $p['kinerja'] ?></td>
    <td><?= $p['disiplin'] ?></td>
    <td><?= $p['kehadiran'] ?></td>
</tr>
<?php endforeach; ?>

</tbody>

</table>

<script>
document.getElementById("filterNilai").addEventListener("keyup", function(){

    let input = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableNilai tbody tr");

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