<?php
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
<style>
/* PAKSA SEMUA ELEMEN SATU BOX MODEL */
*{
    box-sizing: border-box;
}

body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f0f2f5;
}

.container{
    width:100%;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding-top:40px;
}

.card{
    background:#ffffff;
    width:520px;
    padding:35px;
    border-radius:10px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:30px;
    color:#333;
}

label{
    display:block;
    font-weight:bold;
    margin-bottom:6px;
    color:#444;
}

/* SATUKAN UKURAN INPUT, SELECT, BUTTON, LINK */
input,
select,
button,
.btn-secondary{
    width:100%;
    padding:12px;
    font-size:15px;
    border-radius:6px;
}

/* INPUT & SELECT */
input,
select{
    border:1px solid #ccc;
    margin-bottom:20px;
    background:#fff;
}

/* BUTTON SIMPAN */
button{
    border:none;
    background:#0d6efd;
    color:#fff;
    cursor:pointer;
}

button:hover{
    background:#084298;
}

/* BUTTON KEMBALI */
.btn-secondary{
    display:block;
    text-align:center;
    text-decoration:none;
    background:#6c757d;
    color:#fff;
    margin-top:14px;
}

.btn-secondary:hover{
    background:#5a6268;
}
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Edit Data Mahasiswa</h2>

        <form action="proses_edit.php" method="post">
            <input type="hidden" name="id" value="<?= $data['id']; ?>">

            <label>Nama</label>
            <input type="text" name="nama" value="<?= $data['nama']; ?>" required>

            <label>NPM</label>
            <input type="text" name="npm" value="<?= $data['npm']; ?>" required>

            <label>Jurusan</label>
            <select name="jurusan" required>
                <option value="">-- Pilih Jurusan --</option>
                <option value="Informatika" <?= ($data['jurusan']=="Informatika") ? "selected" : "" ?>>Informatika</option>
                <option value="Sistem Informasi" <?= ($data['jurusan']=="Sistem Informasi") ? "selected" : "" ?>>Sistem Informasi</option>
                <option value="Teknik Komputer" <?= ($data['jurusan']=="Teknik Komputer") ? "selected" : "" ?>>Teknik Komputer</option>
                <option value="Manajemen" <?= ($data['jurusan']=="Manajemen") ? "selected" : "" ?>>Manajemen</option>
            </select>

            <button type="submit">Simpan Perubahan</button>
            <a href="index.php" class="btn-secondary">Kembali ke Data Mahasiswa</a>
        </form>
    </div>
</div>

</body>
</html>
