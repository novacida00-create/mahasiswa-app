<?php
require_once 'koneksi.php';

$id      = $_POST['id'];
$nama    = $_POST['nama'];
$npm     = $_POST['npm'];
$jurusan = $_POST['jurusan'];

$query = mysqli_query($koneksi, "
    UPDATE mahasiswa 
    SET 
        nama='$nama',
        npm='$npm',
        jurusan='$jurusan'
    WHERE id='$id'
");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal mengupdate data";
}
