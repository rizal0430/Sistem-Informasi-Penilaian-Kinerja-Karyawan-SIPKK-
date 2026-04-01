<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>
    <style>
        body{
            font-family: Arial;
        }

        h3{
            text-align:center;
        }

        table{
            border-collapse: collapse;
            width:100%;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:8px;
            text-align:center;
        }

    </style>
</head>

<body>

<h3>Data Karyawan</h3>

<table>
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Bagian</th>
<th>Jabatan</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($karyawan as $k): ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $k['nama'] ?></td>
<td><?= $k['nama_bagian'] ?></td>
<td><?= $k['nama_jabatan'] ?></td>
</tr>

<?php endforeach; ?>

</tbody>
</table>

</body>
</html>