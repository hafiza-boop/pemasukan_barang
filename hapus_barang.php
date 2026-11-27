
<?php
include 'config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die("ID barang tidak valid.");
}

$query = mysqli_prepare($conn,
    "DELETE FROM barang WHERE id = ?");

mysqli_stmt_bind_param($query, "i", $id);

if (mysqli_stmt_execute($query)) {

    header("Location: barang.php");
    exit;

} else {

    if (mysqli_errno($conn) == 1451) {
        echo "<script>
            alert('Barang tidak dapat dihapus karena sudah memiliki riwayat pemeriksaan!');
            window.location='barang.php';
        </script>";
    } else {
        echo "Gagal menghapus barang.";
    }
}
?>
