<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>
    <?php
        include "src/components/navbar.php";
    ?>

    <!-- AWAL HERO -->
    <section class="hero" id="hero">
        <div class="hero-content">
            <div class="row">
                <div class="col">
                    <p class="text-hero">
                        <span>Membangun Generasi</span> <br>
                        <span>Unggul untuk Masa Depan</span> <br>
                        <span>yang Lebih Baik</span>
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <a href="../pages/alur-daftar.php" class="info-daftar">Alur Pendaftaran</a>
                    <button>Pendaftaran Mahasiswa Baru</button>
                </div>
            </div>
        </div>
    </section>
    <!-- AKHIR HERO -->

    <section class="fakultas">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p>ini adalah section fakultas</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>