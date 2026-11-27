
<?php
include 'config/koneksi.php';

if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama_barang']);
    $kategori = trim($_POST['kategori']);
    $jumlah = (int) $_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);

    if ($nama != '' && $jumlah >= 0) {

        $query = mysqli_prepare($conn,
            "INSERT INTO barang
            (nama_barang, kategori, jumlah, lokasi)
            VALUES (?, ?, ?, ?)");

        mysqli_stmt_bind_param(
            $query,
            "ssis",
            $nama,
            $kategori,
            $jumlah,
            $lokasi
        );

        if (mysqli_stmt_execute($query)) {
            echo "<script>
                alert('Data barang berhasil ditambahkan!');
                window.location='barang.php';
            </script>";
            exit;
        } else {
            $error = "Gagal menyimpan data barang.";
        }

    } else {
        $error = "Nama barang wajib diisi dan jumlah tidak boleh negatif.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="sidebar">
    <h2>SIM Barang</h2>

    <a href="index.php">Dashboard</a>
    <a href="barang.php">Data Barang</a>
    <a href="pemeriksaan.php">Pemeriksaan</a>
    <a href="riwayat.php">Riwayat</a>
</div>

<div class="main">

    <h1>Tambah Barang</h1>
    <p>Silakan masukkan data barang baru.</p>

    <?php if (isset($error)) { ?>
        <p style="color:red;">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Nama Barang</label>
        <input type="text" name="nama_barang"
               placeholder="Masukkan nama barang" required>

        <label>Kategori Barang</label>
        <input type="text" name="kategori"
               placeholder="Contoh: Elektronik" required>

        <label>Jumlah Barang</label>
        <input type="number" name="jumlah"
               placeholder="Masukkan jumlah barang"
               min="0" required>

        <label>Lokasi Barang</label>
        <input type="text" name="lokasi"
               placeholder="Contoh: Ruang Kantor" required>

        <br><br>

        <button type="submit" name="simpan">
            Simpan Barang
        </button>

        <a href="barang.php" class="btn">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
