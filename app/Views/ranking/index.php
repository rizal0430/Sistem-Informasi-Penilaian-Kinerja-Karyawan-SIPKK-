<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h3>Ranking Kinerja Karyawan</h3>

<input type="text" id="filterRanking" class="form-control mb-3" placeholder="Cari karyawan...">

<table id="tableRanking" class="table table-bordered table-striped">

<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Bagian</th>
    <th>Jabatan</th>
    <th>Total Nilai</th>
    <th>Ranking</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($ranking as $r): ?>
<tr>

<td><?= $no++ ?></td>
<td><?= $r['nama_karyawan']; ?></td>
<td><?= $r['nama_bagian']; ?></td>
<td><?= $r['nama_jabatan']; ?></td>
<td><b><?= $r['total_nilai']; ?></b></td>

<td>
<?php if($r['ranking']==1): ?>
🥇 <?= $r['ranking']; ?>
<?php elseif($r['ranking']==2): ?>
🥈 <?= $r['ranking']; ?>
<?php elseif($r['ranking']==3): ?>
🥉 <?= $r['ranking']; ?>
<?php else: ?>
<?= $r['ranking']; ?>
<?php endif; ?>
</td>

</tr>
<?php endforeach; ?>

</tbody>
</table>


<script>
document.getElementById("filterRanking").addEventListener("keyup", function(){

    let input = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableRanking tbody tr");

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