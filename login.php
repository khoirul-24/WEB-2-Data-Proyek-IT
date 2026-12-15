<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung arahkan ke halaman utama
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$pesan_error = "";

if (isset($_POST['btn_login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM login WHERE username='$username' AND password='$password'");
    $cek   = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $pesan_error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Transaksi Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fdf2f8; /* Pink lembut flat */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            background-color: #ffffff;
            border: 1px solid #fbcfe8;
            border-top: 6px solid #ec4899; /* Pink Utama Flat */
            border-radius: 6px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.08);
        }
        .form-control {
            background-color: #fffbfc;
            border: 1px solid #f9a8d4;
            color: #1f2937;
            border-radius: 4px;
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: #10b981; /* Hijau Emerald saat fokus */
            box-shadow: none;
        }
        .btn-hijau {
            background-color: #10b981; /* Hijau Flat */
            border: none;
            color: #ffffff;
            font-weight: 600;
            border-radius: 4px;
        }
        .btn-hijau:hover {
            background-color: #059669;
            color: #ffffff;
        }
        .badge-pink {
            background-color: #ec4899;
            color: #ffffff;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 3px;
        }
        .btn-lihat {
            background-color: #fce7f3;
            border: 1px solid #f9a8d4;
            color: #be185d;
            font-size: 13px;
        }
        .btn-lihat:hover {
            background-color: #fbcfe8;
            color: #9d174d;
        }
    </style>
</head>
<body>

<div class="card card-login p-4">
    <div class="text-center mb-4">
        <span class="badge-pink mb-2 d-inline-block">NIM: 251011750228</span>
        <h4 class="fw-bold mb-1" style="color:#be185d;">LOGIN</h4>
        <p class="text-muted small mb-0">Data Transaksi Keuangan - Web 2</p>
    </div>

    <?php if ($pesan_error != "") : ?>
        <div class="py-2 px-3 small text-center mb-3" style="background-color:#ffe4e6; color:#be123c; border:1px solid #fda4af; border-radius:4px;">
            <?= $pesan_error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Password</label>
            <div class="input-group">
                <input type="password" name="password" id="inputPass" class="form-control" placeholder="Masukkan password" required>
                <button type="button" class="btn btn-lihat" onclick="lihatPassword()">Lihat</button>
            </div>
        </div>
        <button type="submit" name="btn_login" class="btn btn-hijau w-100 py-2 mt-2">Login</button>
    </form>
</div>

<script>
function lihatPassword() {
    var input = document.getElementById("inputPass");
    if (input.type === "password") {
        input.type = "text";
    } else {
        input.type = "password";
    }
}
</script>
</body>
</html>