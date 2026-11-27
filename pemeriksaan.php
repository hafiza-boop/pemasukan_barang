
<?php
include 'config/koneksi.php';

$data = mysqli_query($conn, "
    SELECT pemeriksaan.*, barang.nama_barang
    FROM pemeriksaan
    JOIN barang ON pemeriksaan.barang_id = barang.id
    ORDER BY pemeriksaan.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemeriksaan Barang</title>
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

    <h1>Pemeriksaan Barang</h1>
    <p>Kelola hasil pemeriksaan kondisi barang.</p>

    <br>

    <a href="tambah_pemeriksaan.php" class="btn">
        + Tambah Pemeriksaan
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Tanggal</th>
            <th>Kondisi</th>
            <th>Keterangan</th>
        </tr>

        <?php
        $no = 1;
        while ($p = mysqli_fetch_assoc($data)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($p['nama_barang']); ?></td>
            <td><?= htmlspecialchars($p['tanggal']); ?></td>
            <td><?= htmlspecialchars($p['kondisi']); ?></td>
            <td><?= htmlspecialchars($p['keterangan'] ?? ''); ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
