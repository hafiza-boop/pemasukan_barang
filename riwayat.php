
<?php
include 'config/koneksi.php';

// Mengambil seluruh riwayat pemeriksaan
$data = mysqli_query($conn, "
    SELECT pemeriksaan.*, barang.nama_barang
    FROM pemeriksaan
    JOIN barang ON pemeriksaan.barang_id = barang.id
    ORDER BY pemeriksaan.tanggal DESC,
             pemeriksaan.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemeriksaan</title>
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

    <h1>Riwayat Pemeriksaan</h1>
    <p>Daftar seluruh pemeriksaan barang yang telah dilakukan.</p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Tanggal Pemeriksaan</th>
            <th>Kondisi</th>
            <th>Keterangan</th>
        </tr>

        <?php
        $no = 1;

        while ($p = mysqli_fetch_assoc($data)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>

            <td>
                <?= htmlspecialchars($p['nama_barang']); ?>
            </td>

            <td>
                <?= date('d-m-Y', strtotime($p['tanggal'])); ?>
            </td>

            <td>
                <?php if ($p['kondisi'] == 'Baik') { ?>

                    <span class="status baik">Baik</span>

                <?php } elseif ($p['kondisi'] == 'Rusak Ringan') { ?>

                    <span class="status ringan">Rusak Ringan</span>

                <?php } else { ?>

                    <span class="status berat">Rusak Berat</span>

                <?php } ?>
            </td>

            <td>
                <?= htmlspecialchars($p['keterangan'] ?? ''); ?>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
