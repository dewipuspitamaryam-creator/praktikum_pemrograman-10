<?php
session_start();
include 'koneksi.php';

$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk"))['total'];

$total_kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kategori"))['total'];

$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelanggan"))['total'];

$total_stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(stok) AS total FROM produk"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fff7fa;
    color: #555;
}

.sidebar {
    width: 220px;
    height: 100vh;
    position: fixed;
    background: #d982a6;
    padding: 20px;
    box-sizing: border-box;
}

.sidebar h2 {
    color: white;
    text-align: center;
    font-size: 22px;
}

.sidebar p {
    color: white;
    text-align: center;
    font-size: 13px;
}

.sidebar a {
    display: block;
    padding: 12px;
    margin: 6px 0;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.sidebar a:hover {
    background: #c75b83;
}

.sidebar .logout {
    background: #b83250;
    margin-top: 25px;
}

.main {
    margin-left: 220px;
    padding: 30px;
}

h1 {
    color: #c75b83;
}

.cards {
    display: grid;
    grid-template-columns: repeat(2, minmax(180px, 1fr));
    gap: 18px;
    max-width: 650px;
    margin-top: 25px;
}

.card {
    background: white;
    padding: 20px;
    border: 1px solid #f0d5e0;
    border-radius: 8px;
}

.card h3 {
    color: #c75b83;
    font-size: 17px;
}

.card p {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 5px;
}

@media (max-width: 600px) {
    .sidebar {
        width: 160px;
    }

    .main {
        margin-left: 160px;
        padding: 15px;
    }

    .cards {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Menu</h2>
    <p>ADMIN</p>

    <a href="index.php">Dashboard</a>
    <a href="produk.php">Produk</a>
    <a href="tambah.php">Tambah Produk</a>
    <a href="kategori.php">Kategori</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="jenis_pelanggan.php">Jenis Pelanggan</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="main">

    <h1>Dashboard</h1>
    <p>Selamat datang di halaman utama.</p>

    <div class="cards">

        <div class="card">
            <h3>Total Produk</h3>
            <p><?= $total_produk ?></p>
        </div>

        <div class="card">
            <h3>Total Kategori</h3>
            <p><?= $total_kategori ?></p>
        </div>

        <div class="card">
            <h3>Total Pelanggan</h3>
            <p><?= $total_pelanggan ?></p>
        </div>

        <div class="card">
            <h3>Total Stok</h3>
            <p><?= $total_stok ?></p>
        </div>

    </div>

</div>

</body>
</html>