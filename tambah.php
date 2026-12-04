<?php
include 'koneksi.php';

$error = '';

if (isset($_POST['simpan'])) {

    $nama_produk = trim($_POST['nama_produk']);
    $merek = trim($_POST['merek']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];

    if ($nama_produk == '' || $merek == '' || $harga == '' || $stok == '' || $id_kategori == '') {
        $error = "Semua data harus diisi!";
    } else {

        $query = mysqli_prepare($koneksi, "
            INSERT INTO produk
            (nama_produk, merek, harga, stok, id_kategori)
            VALUES (?, ?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $query,
            "ssiii",
            $nama_produk,
            $merek,
            $harga,
            $stok,
            $id_kategori
        );

        if (mysqli_stmt_execute($query)) {
            echo "<script>
                alert('Produk berhasil ditambahkan!');
                window.location='index.php';
            </script>";
        } else {
            $error = "Gagal menyimpan produk: " . mysqli_error($koneksi);
        }
    }
}

// Mengambil kategori dari database
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Produk Baru</title>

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
    outline: none;
    background: #fff9fc;
    font-size: 15px;
}

input:focus,
select:focus {
    border-color: #d34d87;
    box-shadow: 0 0 5px #f2bfd5;
}

.btn-simpan {
    width: 100%;
    padding: 13px;
    border: none;
    background: #d34d87;
    color: white;
    border-radius: 9px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 10px;
}

.btn-simpan:hover {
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

.icon {
    text-align: center;
    font-size: 35px;
    margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="container">

    <div class="icon">🌸</div>

    <h1>Tambah Produk Baru</h1>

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
                   placeholder="Masukkan nama produk"
                   required>
        </div>

        <div class="form-group">
            <label>Merek</label>
            <input type="text"
                   name="merek"
                   placeholder="Masukkan merek produk"
                   required>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number"
                   name="harga"
                   placeholder="Masukkan harga produk"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number"
                   name="stok"
                   placeholder="Masukkan jumlah stok"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label>Kategori</label>

            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>

                <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>

                    <option value="<?= $row['id_kategori']; ?>">
                        <?= htmlspecialchars($row['nama_kategori']); ?>
                    </option>

                <?php } ?>

            </select>
        </div>

        <button type="submit" name="simpan" class="btn-simpan">
            💗 Simpan Produk
        </button>

    </form>

    <a href="index.php" class="btn-kembali">
        ⬅ Kembali ke Daftar Produk
    </a>

</div>

</body>
</html>