<?php
include("inc/koneksi.php");

$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: auto; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #007bff; color: #fff; }
        a { text-decoration: none; color: #007bff; }
        .tambah { display: block; width: 80%; margin: 20px auto; text-align: right; }
    </style>
</head>
<body>

<h2 style="text-align:center;">DATA MAHASISWA</h2>

<div class="tambah">
    <a href="tambah.php">Tambah Data Mahasiswa</a>
</div>

<table>
    <tr>
        <th>No</th>
        <th>NPM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>".$no++."</td>
                <td>".$row['npm']."</td>
                <td>".$row['nama']."</td>
                <td>".$row['jurusan']."</td>
                <td>
                    <a href='edit.php?id=".$row['id']."'>Edit</a> | 
                    <a href='hapus.php?id=".$row['id']."' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
                </td>
              </tr>";
    }
    ?>
</table>

</body>
</html>
