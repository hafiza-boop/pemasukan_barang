
<?php
include 'config/koneksi.php';

// Mengambil data barang
$barang = mysqli_query($conn, "
    SELECT * FROM barang ORDER BY nama_barang ASC
");

// Proses menyimpan pemeriksaan
if (isset($_POST['simpan'])) {

    $barang_id = (int) $_POST['barang_id'];
    $tanggal = $_POST['tanggal'];
    $kondisi = $_POST['kondisi'];
    $keterangan = trim($_POST['keterangan']);

    $pilihan_kondisi = [
        'Baik',
        'Rusak Ringan',
        'Rusak Berat'
    ];

    if ($barang_id <= 0 || !in_array($kondisi, $pilihan_kondisi, true)) {
        $error = "Data pemeriksaan tidak valid.";
    } else {

        $cek = mysqli_prepare($conn,
            "SELECT id FROM barang WHERE id = ?");

        mysqli_stmt_bind_param($cek, "i", $barang_id);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) == 0) {
            $error = "Barang tidak ditemukan.";
        } else {

            $query = mysqli_prepare($conn, "
                INSERT INTO pemeriksaan
                (barang_id, tanggal, kondisi, keterangan)
                VALUES (?, ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $query,
                "isss",
                $barang_id,
                $tanggal,
                $kondisi,
                $keterangan
            );

            if (mysqli_stmt_execute($query)) {
                header("Location: pemeriksaan.php");
                exit;
            } else {
                $error = "Gagal menyimpan pemeriksaan.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemeriksaan</title>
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

    <h1>Tambah Pemeriksaan</h1>
    <p>Masukkan hasil pemeriksaan barang.</p>

    <?php if (isset($error)) { ?>
        <p style="color:red; margin-top:15px;">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Nama Barang</label>

        <select name="barang_id" required>
            <option value="">-- Pilih Barang --</option>

            <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                <option value="<?= $b['id']; ?>">
                    <?= htmlspecialchars($b['nama_barang']); ?>
                </option>
            <?php } ?>

        </select>

        <label>Tanggal Pemeriksaan</label>

        <input type="date"
               name="tanggal"
               value="<?= date('Y-m-d'); ?>"
               required>

        <label>Kondisi Barang</label>

        <select name="kondisi" required>
            <option value="">-- Pilih Kondisi --</option>
            <option value="Baik">Baik</option>
            <option value="Rusak Ringan">Rusak Ringan</option>
            <option value="Rusak Berat">Rusak Berat</option>
        </select>

        <label>Keterangan</label>

        <textarea name="keterangan"
                  rows="4"
                  placeholder="Masukkan keterangan pemeriksaan..."></textarea>

        <br><br>

        <button type="submit" name="simpan">
            Simpan Pemeriksaan
        </button>

        <a href="pemeriksaan.php" class="btn">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
