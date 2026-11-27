
<?php
include 'config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>SIM Barang</h2>

    <a href="index.php">Dashboard</a>
    <a href="barang.php">Data Barang</a>
    <a href="pemeriksaan.php">Pemeriksaan</a>
    <a href="riwayat.php">Riwayat</a>
</div>

<!-- Konten -->
<div class="main">

    <h1>Data Barang</h1>
    <p>Kelola data barang yang akan diperiksa.</p>

    <br>

    <a href="tambah_barang.php" class="btn">
        + Tambah Barang
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($b = mysqli_fetch_assoc($data)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>

            <td>
                <?= htmlspecialchars($b['nama_barang']); ?>
            </td>

            <td>
                <?= htmlspecialchars($b['kategori']); ?>
            </td>

            <td>
                <?= $b['jumlah']; ?>
            </td>

            <td>
                <?= htmlspecialchars($b['lokasi']); ?>
            </td>

            <td>
                <a href="edit_barang.php?id=<?= $b['id']; ?>">
                    Edit
                </a>

                |

                <a href="hapus_barang.php?id=<?= $b['id']; ?>"
                   onclick="return confirm('Yakin ingin menghapus barang ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
