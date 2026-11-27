
<?php
include 'config/koneksi.php';

// Ambil filter dari URL
$tanggal_mulai = $_GET['tanggal_mulai'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';
$kondisi = $_GET['kondisi'] ?? '';

// Query dasar
$sql = "SELECT pemeriksaan.*, barang.nama_barang
        FROM pemeriksaan
        JOIN barang ON pemeriksaan.barang_id = barang.id
        WHERE 1=1";

// Filter tanggal mulai
if ($tanggal_mulai != '') {
    $tanggal_mulai = mysqli_real_escape_string($conn, $tanggal_mulai);
    $sql .= " AND pemeriksaan.tanggal >= '$tanggal_mulai'";
}

// Filter tanggal akhir
if ($tanggal_akhir != '') {
    $tanggal_akhir = mysqli_real_escape_string($conn, $tanggal_akhir);
    $sql .= " AND pemeriksaan.tanggal <= '$tanggal_akhir'";
}

// Filter kondisi
$daftar_kondisi = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

if (in_array($kondisi, $daftar_kondisi)) {
    $kondisi = mysqli_real_escape_string($conn, $kondisi);
    $sql .= " AND pemeriksaan.kondisi = '$kondisi'";
}

$sql .= " ORDER BY pemeriksaan.tanggal DESC";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pemeriksaan Barang</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Inventaris</h2>
    <a href="index.php">Dashboard</a>
    <a href="barang.php">Data Barang</a>
    <a href="pemeriksaan.php">Pemeriksaan</a>
    <a href="riwayat.php">Riwayat</a>
    <a href="laporan.php">Laporan</a>
</div>

<div class="main">
    <h1>Laporan Pemeriksaan Barang</h1>
    <p>Filter dan cetak laporan pemeriksaan barang.</p>

    <div class="card filter-area">
        <form method="GET" action="laporan.php">

            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai"
                   value="<?php echo htmlspecialchars($tanggal_mulai); ?>">

            <label>Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir"
                   value="<?php echo htmlspecialchars($tanggal_akhir); ?>">

            <label>Kondisi Barang</label>
            <select name="kondisi">
                <option value="">Semua Kondisi</option>
                <option value="Baik" <?php if ($kondisi == 'Baik') echo 'selected'; ?>>
                    Baik
                </option>
                <option value="Rusak Ringan" <?php if ($kondisi == 'Rusak Ringan') echo 'selected'; ?>>
                    Rusak Ringan
                </option>
                <option value="Rusak Berat" <?php if ($kondisi == 'Rusak Berat') echo 'selected'; ?>>
                    Rusak Berat
                </option>
            </select>

            <button type="submit" class="btn">Filter</button>
            <a href="laporan.php" class="btn btn-secondary">Reset</a>
            <button type="button" onclick="window.print()" class="btn">
                Cetak Laporan
            </button>

        </form>
    </div>

    <div class="card">
        <h3>Data Laporan Pemeriksaan</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Tanggal</th>
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                if (mysqli_num_rows($query) > 0) {
                    while ($data = mysqli_fetch_assoc($query)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($data['nama_barang']); ?></td>
                        <td><?php echo htmlspecialchars($data['tanggal']); ?></td>
                        <td><?php echo htmlspecialchars($data['kondisi']); ?></td>
                        <td><?php echo htmlspecialchars($data['keterangan']); ?></td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Tidak ada data pemeriksaan.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
