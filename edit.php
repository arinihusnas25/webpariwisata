<?php
include 'koneksi.php';

// ambil id dari URL
$id_wisata = $_GET['id'];

// ambil data wisata berdasarkan id
$query = mysqli_query($conn, "SELECT * FROM wisata WHERE id_wisata = '$id_wisata'");
$data = mysqli_fetch_assoc($query);

// ambil data kategori untuk dropdown
$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Wisata</title>
</head>
<body>
    <h2>Edit Data Wisata</h2>
    <form action="dashboard.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_wisata" value="<?php echo $data['id_wisata']; ?>">

        <label>Kategori:</label><br>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?php echo $row['id_kategori']; ?>" <?php if ($row['id_kategori'] == $data['id_kategori']) echo 'selected'; ?>>
                    <?php echo $row['nama_kategori']; ?>
                </option>
            <?php } ?>
        </select>
        <br><br>

        <label>Nama Wisata:</label><br>
        <input type="text" name="nama_wisata" value="<?php echo $data['nama_wisata']; ?>" required>
        <br><br>

        <label>Lokasi:</label><br>
        <input type="text" name="lokasi" value="<?php echo $data['lokasi']; ?>" required>
        <br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi" rows="5" cols="40" required><?php echo $data['deskripsi']; ?></textarea>
        <br><br>

        <label>Gambar Sekarang:</label><br>
        <img src="img/<?php echo $data['gambar_url']; ?>" width="120"><br><br>

        <label>Ganti Gambar (jika ingin):</label><br>
        <input type="file" name="gambar">
        <br><br>

        <input type="submit" value="Simpan Perubahan">
    </form>
</body>
</html>
