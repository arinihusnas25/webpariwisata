<?php
include 'koneksi.php';

// Cek apakah parameter id ada di URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID wisata tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit;
}

$id = $_GET['id'];

// Cek apakah data dengan ID tersebut ada di database
$cek = mysqli_query($conn, "SELECT * FROM wisata WHERE id_wisata='$id'");
if (mysqli_num_rows($cek) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit;
}

// Hapus data dari tabel wisata
$query = mysqli_query($conn, "DELETE FROM wisata WHERE id_wisata='$id'");

// Cek hasil penghapusan
if ($query) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='dashboard.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location='dashboard.php';</script>";
}
?>
