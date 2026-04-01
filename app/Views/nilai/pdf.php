<h3>Data Nilai Karyawan</h3>

<table border="1" width="100%" cellpadding="5">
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