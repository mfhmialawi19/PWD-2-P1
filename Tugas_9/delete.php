<?php

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php?pesan=belum_login");
    exit;
}

include 'database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $sql = "DELETE FROM buku WHERE id = $id";
    if (!mysqli_query($koneksi, $sql)) {
        die("Gagal menghapus data: " . mysqli_error($koneksi));
    }
}

header("Location: index.php");
exit;