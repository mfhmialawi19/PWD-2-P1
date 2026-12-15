<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php?pesan=belum_login");
    exit;
}

include 'database.php';
$query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 30px;
            color: #222;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 820px;
            margin-bottom: 14px;
        }

        h2 {
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            color: #ffffff;
            transition: opacity 0.2s ease, transform 0.15s ease;
        }

        .btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .btn-tambah {
            background-color: #16a34a;
            padding: 9px 15px;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .btn-edit {
            background-color: #2563eb;
            padding: 5px 11px;
        }

        .btn-hapus {
            background-color: red;
            padding: 5px 11px;
        }

        .btn-logout {
            background-color: #475569;
            padding: 7px 13px;
        }

        table {
            width: 100%;
            max-width: 820px;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        th {
            background-color: #1e293b;
            color: #ffffff;
            padding: 10px 12px;
            text-align: left;
        }

        td {
            padding: 9px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        tr:hover td {
            background-color: #eef2ff;
        }

        .aksi {
            display: flex;
            gap: 6px;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <h2>Daftar Buku Perpustakaan</h2>
        <div class="user-info">
            <span>Halo, <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong></span>
            <a href="logout.php" class="btn btn-logout" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        </div>
    </div>

    <a href="tambah.php" class="btn btn-tambah">+ Tambah Buku Baru</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Edisi</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['judul']); ?></td>
                <td><?= htmlspecialchars($row['penulis']); ?></td>
                <td><?= htmlspecialchars($row['edisi']); ?></td>
                <td><?= htmlspecialchars($row['stok']); ?></td>
                <td class="aksi">
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-hapus" onclick="return confirm('ASLI YEUH REK DI HAPUS')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>