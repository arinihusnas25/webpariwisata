<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Favorit - Pesona Nusantara</title>
    <link rel="stylesheet" href="favorit.css">
</head>
<body>

    <!-- NAVBAR + HERO -->
    <header>
        <?php include "navbar.php";?>

        <div class="hero">
            <h1>Favorit</h1>
        </div>
    </header>

    <!-- CARD FAVORIT -->
    <section class="favorite-section">

        <div class="card">
            <img src="img/tanah lot.jpeg" alt="Tanah Lot">
            <div class="card-body">
                <h3>Tanah Lot</h3>

                <div class="location">
                    <span>📍</span> Tabanan, Bali
                </div>

                <button class="btn-detail">Lihat Detail</button>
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
