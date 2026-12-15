<?php

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php?pesan=belum_login");
    exit;
}

include 'database.php';


$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM buku WHERE id = $id");
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    echo "Data buku tidak ditemukan.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $edisi   = mysqli_real_escape_string($koneksi, $_POST['edisi']);
    $stok    = (int) $_POST['stok'];

    $sql = "UPDATE buku SET judul = '$judul', penulis = '$penulis', edisi = '$edisi', stok = $stok WHERE id = $id";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>
<body>
    <h2>Edit Data Buku</h2>
    <a href="index.php">&larr; Kembali ke Daftar Buku</a>
    <br><br>

    <form method="POST" action="">
        <label>Judul Buku:</label><br>
        <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']); ?>" required><br><br>

        <label>Penulis:</label><br>
        <input type="text" name="penulis" value="<?= htmlspecialchars($buku['penulis']); ?>" required><br><br>

        <label>Edisi:</label><br>
        <input type="text" name="edisi" value="<?= htmlspecialchars($buku['edisi']); ?>" required><br><br>

        <label>Jumlah Stok:</label><br>
        <input type="number" name="stok" min="0" value="<?= htmlspecialchars($buku['stok']); ?>" required><br><br>

        <button type="submit">Update Buku</button>
    </form>
</body>
</html>