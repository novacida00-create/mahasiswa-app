<?php 
include 'koneksi.php';

$id = $_POST['id'];
$npm = $_POST['npm'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];

mysqli_query($koneksi,"UPDATE mahasiswa SET npm='$npm', nama='$nama', jurusan='$jurusan' WHERE id='$id'");

header("location:index.php");
?>
