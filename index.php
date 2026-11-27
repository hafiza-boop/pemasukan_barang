
<?php
include 'config/koneksi.php';

// Menghitung total barang
$query_barang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang");
$total_barang = mysqli_fetch_assoc($query_barang)['total'];

// Menghitung total pemeriksaan
$query_periksa = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemeriksaan");
$total_periksa = mysqli_fetch_assoc($query_periksa)['total'];

// Menghitung barang kondisi baik
$query_baik = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemeriksaan WHERE kondisi='Baik'");
$total_baik = mysqli_fetch_assoc($query_baik)['total'];

// Menghitung barang rusak
$query_rusak = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemeriksaan WHERE kondisi LIKE 'Rusak%'");
$total_rusak = mysqli_fetch_assoc($query_rusak)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemeriksaan Barang</title>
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

    <h1>Dashboard</h1>
    <p>Selamat datang di Sistem Informasi Pemeriksaan Barang.</p>

    <div class="cards">

        <div class="card">
            <h3>Total Barang</h3>
            <h2><?php echo $total_barang; ?></h2>
        </div>

        <div class="card">
            <h3>Total Pemeriksaan</h3>
            <h2><?php echo $total_periksa; ?></h2>
        </div>

        <div class="card">
            <h3>Barang Kondisi Baik</h3>
            <h2><?php echo $total_baik; ?></h2>
        </div>

        <div class="card">
            <h3>Barang Rusak</h3>
            <h2><?php echo $total_rusak; ?></h2>
        </div>

    </div>

</div>

</body>
</html>
