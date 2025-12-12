<?php
include("inc/koneksi.php");

$nama = $_POST['nama'];
$npm = $_POST['npm'];
$jurusan = $_POST['jurusan'];

$query = "INSERT INTO mahasiswa (npm, nama, jurusan) VALUES ('$npm', '$nama', '$jurusan')";
mysqli_query($koneksi, $query);

header("location:index.php"); // setelah simpan, langsung kembali ke daftar
exit;
?>
