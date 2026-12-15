<?php

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php?pesan=belum_login");
    exit;
}


include 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $edisi   = mysqli_real_escape_string($koneksi, $_POST['edisi']);
    $stok    = (int) $_POST['stok'];

    $sql = "INSERT INTO buku (judul, penulis, edisi, stok) VALUES ('$judul', '$penulis', '$edisi', $stok)";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku Baru</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 30px;
            color: #222;
        }

        .card {
            max-width: 480px;
            background-color: #ffffff;
            padding: 24px 28px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.07);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 16px;
        }

        .btn-kembali {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            background-color: #64748b;
            color: #ffffff;
            margin-bottom: 18px;
            transition: opacity 0.2s ease, transform 0.15s ease;
        }

        .btn-kembali:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #334155;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
        }

        .btn-simpan {
            width: 100%;
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            background-color: #16a34a;
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 6px;
            transition: opacity 0.2s ease, transform 0.15s ease;
        }

        .btn-simpan:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Tambah Buku Baru</h2>
        <a href="index.php" class="btn-kembali">&larr; Kembali ke Daftar Buku</a>

        <form method="POST" action="">
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" placeholder="Contoh: Dilan dan milea" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" placeholder="Contoh: Ujang recing" required>
            </div>

            <div class="form-group">
                <label>Edisi</label>
                <input type="text" name="edisi" placeholder="Contoh: Edisi 1" required>
            </div>

            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" min="0" value="1" required>
            </div>

            <button type="submit" class="btn-simpan">Simpan Buku</button>
        </form>
    </div>
</body>
</html>