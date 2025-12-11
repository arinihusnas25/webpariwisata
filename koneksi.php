<?php
$host = "localhost";
$user = "root";        // username MySQL (default: root)
$pass = "";            // kosong kalau tidak pakai password
$db   = "db_pariwisata";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
