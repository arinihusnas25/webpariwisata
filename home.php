<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesona Nusantara</title>
    <link rel="stylesheet" href="home.css">
</head>
<body>

<?php include 'navbar.php'?>

    <!-- HEADER -->
    <header>

        <div class="header-text">
            <br><br><br>
            <h1>INFO PARIWISATA<br>INDONESIA</h1><br><br>

            <div class="search-box">
                <input type="text" placeholder="Cari destinasi wisata...">
                <button>🔍</button>
            </div>
        </div>
    </header>

    <!-- DESTINASI SECTION -->
    <section class="section-title">
        <h2>Destinasi Wisata Bali</h2>
        <hr>
    </section>

    <!-- CARD CONTAINER -->
    <section class="card-container">

        <!-- CARD 1 -->
        <div class="card">
            <img src="img/tanah lot.jpeg" alt="tanah lot">
            <h3>Tanah Lot</h3>
            <div class="card-info">
                <span>Tabanan, Bali</span>
                <a href="tanah_lot.php" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <!-- CARD 2 -->
        <div class="card">
            <img src="img/kelingking beach.jpg" alt="">
            <h3>Kelingking Beach</h3>
            <div class="card-info">
                <span>Nusa Penida, Bali</span>
                <a href="kelingking.php" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <!-- CARD 3 -->
        <div class="card">
            <img src="img/tirtagangga.jpeg" alt="">
            <h3>Tirta Gangga</h3>
            <div class="card-info">
                <span>Karang Asem, Bali</span>
                <a href="tirta_gangga.php" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <!-- CARD 4 -->
        <div class="card">
            <img src="img/Diamond Beach.jpeg" alt="">
            <h3>Diamond Beach</h3>
            <div class="card-info">
                <span>Nusa Penida, Bali</span>
                <a href="diamond_beach.php" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <!-- CARD 5 -->
        <div class="card">
            <img src="img/Terraced Rice.jpeg" alt="">
            <h3>Tegalalang Rice Terrace</h3>
            <div class="card-info">
                <span>Gianyar, Bali</span>
                <a href="tegalalang_rice.php" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

        <!-- CARD 6 -->
        <div class="card">
            <img src="img/Melasti Beach.jpeg" alt="">
            <h3>Melasti Beach</h3>
            <div class="card-info">
                <span>Badung, Bali</span>
                <a href="Melasti_beach.php" class="btn-detail">Lihat Detail</a>
            </div>
        </div>

    </section>

    <!-- FOOTER -->
    <footer class="footer">
    <div class="footer-wrapper">
        <!-- Kolom 1 -->
        <div class="footer-col">
            <h3 class="footer-logo">Pesona Nusantara</h3>
            <p>Selamat datang di indahnya pariwisata, menikmati pesona alam yang menawan di berbagai unggulan di seluruh Indonesia.</p>
        </div>

        <!-- Kolom 2 -->
        <div class="footer-col">
            <h4>Links</h4>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Kategori</a></li>
                <li><a href="#">Favorit</a></li>
            </ul>
        </div>

        <!-- Kolom 3 -->
        <div class="footer-col">
            <h4>Hubungi Kami</h4>
            <ul>
                <li>@PesonaNusantara.id</li>
                <li>PesonaNusantara@gmail.com</li>
            </ul>
        </div>
    </div>

    <!-- Garis bawah -->
    <div class="footer-bottom">
        <p>&copy; 2025 Pesona Nusantara | Semua Hak Dilindungi</p>
    </div>
</footer>
</body>
</html>
