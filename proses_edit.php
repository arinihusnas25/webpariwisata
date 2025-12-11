<?php
include 'koneksi.php';

$id_wisata   = $_POST['id_wisata'];
$id_kategori = $_POST['id_kategori'];
$nama_wisata = $_POST['nama_wisata'];
$lokasi      = $_POST['lokasi'];
$deskripsi   = $_POST['deskripsi'];

// ambil data lama untuk cek gambar lama
$query = mysqli_query($koneksi, "SELECT * FROM wisata WHERE id_wisata='$id_wisata'");
$data_lama = mysqli_fetch_assoc($query);

// cek apakah ada file baru
if ($_FILES['gambar']['name'] != "") {
    $gambar_baru = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "img/" . $gambar_baru);
    // hapus gambar lama
    unlink("img/" . $data_lama['gambar']);
} else {
    $gambar_baru = $data_lama['gambar'];
}

// update data
$update = mysqli_query($koneksi, "UPDATE wisata SET 
    id_kategori = '$id_kategori',
    nama_wisata = '$nama_wisata',
    lokasi = '$lokasi',
    deskripsi = '$deskripsi',
    gambar = '$gambar_baru'
    WHERE id_wisata = '$id_wisata'
");

if ($update) {
    echo "<script>
        alert('Data berhasil diubah!');
        window.location = 'dashboard.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal mengubah data!');
        window.history.back();
    </script>";
}
?>
