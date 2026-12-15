<?php
session_start();
include 'database.php';

// Jika sudah login, langsung arahkan ke index.php
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    $user   = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        // Simpan data user ke session
        $_SESSION['login']    = true;
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Perpustakaan</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #222;
        }
        .card {
            width: 100%;
            max-width: 400px;
            background-color: #ffffff;
            padding: 28px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        h2 { margin-top: 0; margin-bottom: 18px; text-align: center; }
        .form-group { margin-bottom: 14px; }
        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #334155;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .btn-submit {
            width: 100%;
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-submit:hover { opacity: 0.9; }
        .alert-error {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .alert-sukses {
            background-color: #dcfce7;
            color: #15803d;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .link-bawah {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
        }
        .link-bawah a { color: #16a34a; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login Perpustakaan</h2>

        <?php if (isset($_GET['pesan'])): ?>
            <?php if ($_GET['pesan'] === 'register_sukses'): ?>
                <div class="alert-sukses">Registrasi berhasil! Silakan login.</div>
            <?php elseif ($_GET['pesan'] === 'logout'): ?>
                <div class="alert-sukses">Anda telah berhasil logout.</div>
            <?php elseif ($_GET['pesan'] === 'belum_login'): ?>
                <div class="alert-error">Silakan login terlebih dahulu!</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="alert-error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <div class="link-bawah">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</body>
</html>