<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa App</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0f2f5;
        }
        .login-card {
            max-width: 420px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 3px 15px rgba(0,0,0,0.1);
            background: white;
        }
        .title {
            font-weight: 600;
            font-size: 24px;
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-custom {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="title">LOGIN</div>

    <form action="" method="POST">

        <label>Email:</label>
        <input type="text" name="email" class="form-control mb-3" placeholder="Masukkan email" required>

        <label>Password:</label>
        <input type="password" name="password" class="form-control mb-3" placeholder="Masukkan password" required>

        <button type="submit" name="login" class="btn btn-primary btn-custom">LOGIN</button>

    </form>

</div>

</body>
</html>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email' AND password='$pass'");

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['login'] = $email;
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Email atau password salah!');</script>";
    }
}
?>
