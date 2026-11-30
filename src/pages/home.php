<?php
    require_once dirname(__DIR__, 2) . '/config/env.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/css/home.css">
    <link rel="icon" type="image/png" href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/image/Logo-UDI.png">
</head>
<body>
    <?php
        require_once dirname(__DIR__) . "/components/navbar.php";
    ?>

    <!-- AWAL HERO -->
    <section class="hero" id="hero">
        <div class="hero-content">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="hero-badge">Kampus Unggul &#x2022 Inovatif &#x2022 Berkualitas</span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <h1 class="text-hero">Membangun Generasi Unggul</h1>
                            <h2 class="text-hero2">Untuk Masa Depan yang Lebih Baik</h2>
                        </div>
                    </div>
                    <div class="row-btn">
                        <div class="col">
                            <a href="#" class="btn-hero">Jelajahi Kampus</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="stats-kampus">
                <div class="stats-container">
                    <div class="stat-item">
                        <span class="stat-number">12</span>
                        <span class="stat-label">Fakultas</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-number">20</span>
                        <span class="stat-label">Program Studi</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-number">8.500+</span>
                        <span class="stat-label">Mahasiswa Aktif</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-number">450+</span>
                        <span class="stat-label">Dosen & Profesional</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- AKHIR HERO -->

    <!-- AWAL AKADEMIK -->
    <section class="akademik">
        <div class="aka-container">
            <div class="row">
                <div class="col-judul">
                    <h1>Universitas Digital Indonesia</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-card">
                    <span>❔</span>
                    <h2>Mengapa UDI?</h2>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quae, voluptatem repellendus! Praesentium quos sit laboriosam similique non impedit, modi quod.</p>
                </div>
                <div class="col-card">
                    <span class="invers">❕</span>
                    <h2>Tentang Fakultas</h2>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Expedita numquam, et beatae omnis maxime odio quasi consectetur incidunt laborum. Provident?</p>
                </div>
                <div class="col-card">
                    <span>💲</span>
                    <h2>Biaya?</h2>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Fugiat obcaecati officia, distinctio quos natus aperiam officiis commodi ipsam ratione ullam.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- AKHIR AKADEMIK -->

    <!-- AWAL CERITA -->
     <section class="cerita">
        <div class="container">
            <div class="row">
                <div class="col-judul">
                    <h2>KATA MEREKA</h2>
                </div>
            </div>
            <div class="row">
                <div class="carousel-container">

                    <button class="carousel-btn prev" id="prev">
                        &#10094;
                    </button>

                    <div class="carousel-wrapper">
                        <div class="carousel-track" id="carouselTrack">
                            <div class="col-card">
                                <span><img src="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/image/cassanova.png" width="100" alt="image"></span>
                                <h2>Cassanova Yuna</h2>
                                <h3>Alumni</h3>
                                <p>"Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quod totam vel at eveniet fuga ipsam laborum."</p>
                            </div>

                            <div class="col-card">
                                <span><img src="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/image/cassanova.png" width="100" alt="image"></span>
                                <h2>Cassanova Yuna</h2>
                                <h3>Dosen</h3>
                                <p>"Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quod totam vel at eveniet fuga ipsam laborum."</p>
                            </div>

                            <div class="col-card">
                                <span><img src="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/image/cassanova.png" width="100" alt="image"></span>
                                <h2>Cassanova Yuna</h2>
                                <h3>Orang Tua</h3>
                                <p>"Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quod totam vel at eveniet fuga ipsam laborum."</p>
                            </div>

                            <div class="col-card">
                                <span><img src="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/image/cassanova.png" width="100" alt="image"></span>
                                <h2>Cassanova Yuna</h2>
                                <h3>Orang Tua</h3>
                                <p>"Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quod totam vel at eveniet fuga ipsam laborum."</p>
                            </div>

                        </div>
                    </div>

                    <button class="carousel-btn next" id="next">
                        &#10095;
                    </button>
                </div>
            </div>
        </div>
     </section>
    <!-- AKHIR CERITA -->

    <!-- FOOTER -->
     <?php require_once dirname(__DIR__) . "/components/footer.php"; ?>

    <script src="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/js/home.js"></script>
</body>
</html>
