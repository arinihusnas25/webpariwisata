<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_wisata'];
    $lokasi = $_POST['lokasi'];
    $id_kategori = $_POST['id_kategori']; // ambil dari select yang benar
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_POST['gambar_url'];

    // cek dulu apakah id_kategori diisi
    if (empty($id_kategori)) {
        echo "Kategori belum dipilih!";
        exit;
    }

    $query = "INSERT INTO wisata (nama_wisata, lokasi, id_kategori, deskripsi, gambar_url)
              VALUES ('$nama', '$lokasi', '$id_kategori', '$deskripsi', '$gambar')";

    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Tambah Wisata Baru</h2>
<form method="POST">
    Nama Wisata: <input type="text" name="nama_wisata" required><br><br>
    Lokasi: <input type="text" name="lokasi" required><br><br>

    Kategori:
    <select name="id_kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="1">Pantai</option>
        <option value="2">Budaya</option>
        <!-- tambahkan sesuai id_kategori di tabel kategori kamu -->
    </select><br><br>

    Deskripsi:<br>
    <textarea name="deskripsi" rows="4" cols="40"></textarea><br><br>

    URL Gambar: <input type="text" name="gambar_url"><br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="dashboard.php">Batal</a>
</form>
