<?php
session_start(); // mulai sesi login

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah role-nya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    // kalau bukan admin, langsung keluarin session dan balik ke login
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil data wisata dari database (join ke kategori)
$query = mysqli_query($conn, "
    SELECT wisata.id_wisata, wisata.nama_wisata, wisata.lokasi, 
           kategori.nama_kategori AS kategori, 
           wisata.deskripsi, wisata.gambar_url
    FROM wisata
    JOIN kategori ON wisata.id_kategori = kategori.id_kategori
");
?>

<h2>Dashboard Admin – Kelola Wisata</h2>
<a href="tambah.php">Tambah Wisata Baru</a> |
<a href="logout.php">Logout</a> <!-- tombol logout -->
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama Wisata</th>
        <th>Lokasi</th>
        <th>Kategori</th>
        <th>Deskripsi</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($query)) : ?>
        <tr>
            <td><?= $row['id_wisata']; ?></td>
            <td><?= $row['nama_wisata']; ?></td>
            <td><?= $row['lokasi']; ?></td>
            <td><?= $row['kategori']; ?></td>
            <td><?= $row['deskripsi']; ?></td>
            <td><img src="img/<?= $row['gambar_url']; ?>" width="80"></td>
            <td>
                <a href="edit.php?id=<?= $row['id_wisata']; ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row['id_wisata']; ?>" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
