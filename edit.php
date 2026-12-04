<?php
include 'koneksi.php';

// Mengambil ID produk dari URL
$id = $_GET['id'] ?? 0;
$id = (int) $id;

// Mengambil data produk
$query_produk = mysqli_query($koneksi, "
    SELECT * FROM produk WHERE id_produk = $id
");

$produk = mysqli_fetch_assoc($query_produk);

if (!$produk) {
    die("Produk tidak ditemukan!");
}

// Mengambil data kategori
$query_kategori = mysqli_query($koneksi, "
    SELECT * FROM kategori ORDER BY nama_kategori
");

$error = '';

if (isset($_POST['update'])) {

    $nama_produk = trim($_POST['nama_produk']);
    $merek = trim($_POST['merek']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];

    if ($nama_produk == '' || $merek == '' || $harga == '' || $stok == '' || $id_kategori == '') {

        $error = "Semua data harus diisi!";

    } else {

        $query_update = mysqli_prepare($koneksi, "
            UPDATE produk SET
                nama_produk = ?,
                merek = ?,
                harga = ?,
                stok = ?,
                id_kategori = ?
            WHERE id_produk = ?
        ");

        mysqli_stmt_bind_param(
            $query_update,
            "ssiiii",
            $nama_produk,
            $merek,
            $harga,
            $stok,
            $id_kategori,
            $id
        );

        if (mysqli_stmt_execute($query_update)) {

            echo "<script>
                alert('Produk berhasil diperbarui!');
                window.location='index.php';
            </script>";

        } else {
            $error = "Gagal memperbarui produk!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Produk</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    padding: 30px;
    background: #fff0f6;
    color: #633b50;
}

.container {
    max-width: 600px;
    margin: 30px auto;
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 5px 20px #edc4d7;
}

.icon {
    text-align: center;
    font-size: 35px;
}

h1 {
    text-align: center;
    color: #c94e83;
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #92556f;
}

input,
select {
    width: 100%;
    padding: 12px;
    border: 1px solid #e8b4ca;
    border-radius: 9px;
    background: #fff9fc;
    font-size: 15px;
}

input:focus,
select:focus {
    outline: none;
    border-color: #d34d87;
    box-shadow: 0 0 5px #f2bfd5;
}

.btn-update {
    width: 100%;
    padding: 13px;
    border: none;
    background: #d34d87;
    color: white;
    border-radius: 9px;
    font-size: 16px;
    cursor: pointer;
}

.btn-update:hover {
    background: #b63870;
}

.btn-kembali {
    display: block;
    text-align: center;
    margin-top: 18px;
    padding: 12px;
    text-decoration: none;
    color: #c94e83;
    background: #fce1ed;
    border-radius: 9px;
}

.btn-kembali:hover {
    background: #f5c5da;
}

.error {
    background: #ffe0e8;
    color: #a52d58;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
}
</style>
</head>

<body>

<div class="container">

    <div class="icon">🌸</div>

    <h1>Edit Produk</h1>

    <?php if ($error != '') { ?>
        <div class="error">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <label>Nama Produk</label>

            <input type="text"
                   name="nama_produk"
                   value="<?= htmlspecialchars($produk['nama_produk']); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Merek</label>

            <input type="text"
                   name="merek"
                   value="<?= htmlspecialchars($produk['merek'] ?? ''); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Harga</label>

            <input type="number"
                   name="harga"
                   value="<?= htmlspecialchars($produk['harga']); ?>"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label>Stok</label>

            <input type="number"
                   name="stok"
                   value="<?= htmlspecialchars($produk['stok']); ?>"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label>Kategori</label>

            <select name="id_kategori" required>

                <option value="">-- Pilih Kategori --</option>

                <?php while ($row = mysqli_fetch_assoc($query_kategori)) { ?>

                    <option value="<?= $row['id_kategori']; ?>"
                        <?= ($produk['id_kategori'] == $row['id_kategori']) ? 'selected' : ''; ?>>

                        <?= htmlspecialchars($row['nama_kategori']); ?>

                    </option>

                <?php } ?>

            </select>
        </div>

        <button type="submit" name="update" class="btn-update">
            💗 Update Produk
        </button>

    </form>

    <a href="index.php" class="btn-kembali">
        ⬅ Kembali ke Daftar Produk
    </a>

</div>

</body>
</html>