<?php
include 'inc/koneksi.php';

// Ambil semua data mahasiswa
$sql = "SELECT * FROM mahasiswa";
$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <a href="tambah.php">Tambah Data</a><br><br>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Jurusan</th>
        </tr>
        <?php
        $no = 1;
        while($row = mysqli_fetch_assoc($query)){
            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>".$row['nama']."</td>";
            echo "<td>".$row['npm']."</td>";
            echo "<td>".$row['jurusan']."</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
