<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Data Mahasiswa</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    padding: 35px;                 /* JARAK BACKGROUND */
    display: flex;
    justify-content: center;
    align-items: center;
    background: #edeff2;
    font-family: Arial, sans-serif;
}

/* === CARD FORM (LEBIH RINGKAS) === */
.form-container {
    background: #ffffff;
    padding: 30px 45px;            /* DIPERKECIL */
    border-radius: 14px;
    width: 580px;                  /* DIPERKECIL */
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

h2 {
    text-align: center;
    margin-bottom: 28px;
    font-size: 26px;
}

/* === FORM === */
label {
    display: block;
    font-weight: bold;
    margin-bottom: 6px;
    font-size: 15px;
}

input, select {
    width: 100%;
    padding: 14px;                 /* DIPERKECIL */
    margin-bottom: 18px;           /* DIPERKECIL */
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
}

/* === BUTTON === */
.btn {
    width: 100%;
    padding: 16px;                 /* TETAP BESAR */
    border: none;
    border-radius: 10px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 12px;
    color: white;
}

.btn-primary {
    background: #007bff;
}

.btn-primary:hover {
    background: #0056b3;
}

.btn-secondary {
    background: #6c757d;
}

.btn-secondary:hover {
    background: #545b62;
}
</style>
</head>

<body>

<div class="form-container">
    <h2>Tambah Data Mahasiswa</h2>

    <form action="proses_tambah.php" method="post">
        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>NPM</label>
        <input type="text" name="npm" required>

        <label>Jurusan</label>
        <select name="jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <option>Informatika</option>
            <option>Sistem Informasi</option>
            <option>Teknik Komputer</option>
            <option>Manajemen</option>
        </select>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <button type="button" class="btn btn-secondary"
            onclick="window.location='index.php'">
            Kembali ke Daftar
        </button>
    </form>
</div>

</body>
</html>
