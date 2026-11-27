
<?php
include 'config/koneksi.php';

// Mengambil ID barang
$id = (int)($_GET['id'] ?? 0);

// Mengambil data barang
$query = mysqli_prepare($conn, "SELECT * FROM barang WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$barang = mysqli_fetch_assoc($result);

if (!$barang) {
    die("Data barang tidak ditemukan!");
}

// Proses update
if (isset($_POST['update'])) {

    $nama = trim($_POST['nama_barang']);
    $kategori = trim($_POST['kategori']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);

    if ($nama != '' && $jumlah >= 0) {

        $query = mysqli_prepare($conn,
            "UPDATE barang SET
            nama_barang = ?,
            kategori = ?,
            jumlah = ?,
            lokasi = ?
            WHERE id = ?");

        mysqli_stmt_bind_param(
            $query,
            "ssisi",
            $nama,
            $kategori,
            $jumlah,
            $lokasi,
            $id
        );

        if (mysqli_stmt_execute($query)) {
            header("Location: barang.php");
            exit;
        } else {
            $error = "Gagal mengubah data barang.";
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
    <title>Edit Barang</title>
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

    <h1>Edit Barang</h1>
    <p>Silakan ubah data barang.</p>

    <?php if (isset($error)) { ?>
        <p style="color:red;">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Nama Barang</label>
        <input type="text" name="nama_barang"
        value="<?= htmlspecialchars($barang['nama_barang']); ?>"
        required>

        <label>Kategori Barang</label>
        <input type="text" name="kategori"
        value="<?= htmlspecialchars($barang['kategori']); ?>"
        required>

        <label>Jumlah Barang</label>
        <input type="number" name="jumlah"
        value="<?= $barang['jumlah']; ?>"
        min="0" required>

        <label>Lokasi Barang</label>
        <input type="text" name="lokasi"
        value="<?= htmlspecialchars($barang['lokasi']); ?>"
        required>

        <br><br>

        <button type="submit" name="update">
            Update Barang
        </button>

        <a href="barang.php" class="btn">Kembali</a>

    </form>

</div>

</body>
</html>
