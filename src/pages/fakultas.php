<?php
    require_once dirname(__DIR__) . '/../config/env.php';
    require_once dirname(__DIR__) . '/../config/database.php';

    $stmt = $pdo->query("SELECT * FROM statistik ORDER BY id DESC LIMIT 1");
    $data = $stmt->fetch(PDO::FETCH_OBJ);

    // Penanganan jika DB kosong
    if (!$data) {
        $data = (object) [
            'jumlah_fakultas' => 0,
            'jumlah_mahasiswa' => 0,
        ];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fakultas</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>/assets/css/fakultas.css">
    <link rel="icon" type="image/png" href="<?= $_ENV['BASE_URL'] ?>/assets/image/Logo-UDI.png">
</head>
<body>
    <?php
        require_once dirname(__DIR__) . "/components/navbar.php";
    ?>

    <!-- AWAL HERO -->
    <section class="hero" id="hero">
        <div class="hero-content">
            <div class="row">
                <div class="col">
                    <span class="hero-badge">UNIVERSITAS DIGITAL INDONESIA</span>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <h1 class="text-hero">Temukan Potensi, Bangun <span>Masa Depan.</span></h1>
                    <h2 class="text-hero2">Jelajahi berbagai fakultas dan temukan bidang ilmu yang sesuai dengan minat serta aspirasi masa depanmu.</h2>
                </div>
            </div>
            <div class="row-btn">
                <div class="col">
                    <a href="#fakultas" class="btn-hero">Jelajahi Fakultas ➜</a>
                </div>
            </div>
            <div class="stats-kampus">
                <div class="stats-container">
                    <div class="stat-item">
                        <span class="stat-icon">🎓</span>
                        <div>
                            <span class="stat-number"><?= htmlspecialchars($data->jumlah_fakultas) ?></span>
                            <span class="stat-label">Fakultas</span>
                        </div>
                    </div>

                    <div class="stat-item">
                        <span class="stat-icon">👥</span>
                        <div>
                            <span class="stat-number"><?= htmlspecialchars($data->jumlah_mahasiswa) ?>+</span>
                            <span class="stat-label">Mahasiswa</span>
                        </div>
                    </div>

                    <div class="stat-item">
                        <span class="stat-icon">🏆</span>
                        <div>
                            <span class="stat-number">Unggul</span>
                            <span class="stat-label">di Era Digital</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- AKHIR HERO -->

    <!-- AWAL TENTANG -->
    <section class="tentang">
        <div class="tentang-container">
            <div class="col-teks">
                <span class="label">TENTANG PENDIDIKAN KAMI</span>
                <h1>Pendidikan yang Membuka <span>Peluang.</span></h1>
                <p>Universitas Digital Indonesia menghadirkan lingkungan pendidikan yang mendukung pengembangan potensi akademik, kreativitas, serta kemampuan profesional mahasiswa di era digital.</p>
                <a href="#" class="btn-garis">Kenali Lebih Lanjut ➜</a>
            </div>
            <div class="col-gambar">
                <img src="<?= $_ENV['BASE_URL'] ?>/assets/image/fakultas/mahasiswa-mengobrol.jpg" alt="mahasiswa">
            </div>
        </div>
    </section>
    <!-- AKHIR TENTANG -->

    <!-- AWAL FAKULTAS -->
    <section class="fakultas" id="fakultas">
        <div class="fak-container">
            <div class="row">
                <div class="col-judul">
                    <span class="label">FAKULTAS KAMI</span>
                    <h1>Jelajahi Fakultas</h1>
                    <p>Pilih bidang keilmuan yang menjadi langkah awal perjalanan akademikmu.</p>
                </div>
            </div>
            <div class="row-card">

                <div class="col-card card-1">
                    <div class="card-gambar">
                        <img src="<?= $_ENV['BASE_URL'] ?>/assets/image/fakultas/teknologi.jpg" alt="image">
                        <span class="nomor">01</span>
                    </div>
                    <div class="card-isi">
                        <span class="kategori">TECHNOLOGY &amp; INNOVATION</span>
                        <h2>Fakultas Teknologi Informasi</h2>
                        <p>Mempelajari perkembangan teknologi, sistem informasi, dan inovasi digital untuk masa depan.</p>
                        <a href="#">Selengkapnya ➜</a>
                    </div>
                </div>

                <div class="col-card card-2">
                    <div class="card-gambar">
                        <img src="<?= $_ENV['BASE_URL'] ?>/assets/image/fakultas/mahasiswa-ekonomi.jpg" alt="image">
                        <span class="nomor">02</span>
                    </div>
                    <div class="card-isi">
                        <span class="kategori">BUSINESS &amp; MANAGEMENT</span>
                        <h2>Fakultas Ekonomi dan Bisnis</h2>
                        <p>Mengembangkan kompetensi di bidang ekonomi dan manajemen.</p>
                        <a href="#">Selengkapnya ➜</a>
                    </div>
                </div>

                <div class="col-card card-3">
                    <div class="card-gambar">
                        <img src="<?= $_ENV['BASE_URL'] ?>/assets/image/fakultas/teknik.jpg" alt="image">
                        <span class="nomor">03</span>
                    </div>
                    <div class="card-isi">
                        <span class="kategori">ENGINEERING &amp; DEVELOPMENT</span>
                        <h2>Fakultas Teknik</h2>
                        <p>Mendorong kemampuan rekayasa dan pengembangan teknologi.</p>
                        <a href="#">Selengkapnya ➜</a>
                    </div>
                </div>

                <div class="col-card card-4">
                    <div class="card-gambar">
                        <img src="<?= $_ENV['BASE_URL'] ?>/assets/image/fakultas/ilkom.jpg" alt="image">
                        <span class="nomor">04</span>
                    </div>
                    <div class="card-isi">
                        <span class="kategori">COMMUNICATION &amp; MEDIA</span>
                        <h2>Fakultas Ilmu Komunikasi</h2>
                        <p>Mempelajari komunikasi, media digital, dan strategi penyampaian informasi.</p>
                        <a href="#">Selengkapnya ➜</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- AKHIR FAKULTAS -->

    <!-- AWAL KEHIDUPAN -->
    <section class="kehidupan">
        <div class="kehidupan-container">
            <div class="col-gambar">
                <img src="<?= $_ENV['BASE_URL'] ?>/assets/image/fakultas/kehidupan-akademik.jpg" alt="kehidupan kampus">
            </div>
            <div class="col-teks">
                <span class="label">KEHIDUPAN AKADEMIK</span>
                <h1>Lebih dari Sekadar <span>Ruang Kelas.</span></h1>
                <p>Di UDI, kamu tidak hanya belajar, tetapi juga berkolaborasi, berkembang, dan mengejar berbagai kesempatan.</p>
                <a href="#" class="btn-garis">Jelajahi Kehidupan Kampus ➜</a>
            </div>
        </div>
    </section>
    <!-- AKHIR KEHIDUPAN -->

    <!-- AWAL DAFTAR -->
    <section class="daftar">
        <div class="daftar-container">
            <div class="col-teks">
                <span class="label">YOUR FUTURE STARTS HERE</span>
                <h1>Mulai Perjalanan <span>Akademikmu.</span></h1>
                <p>Temukan bidang yang kamu minati dan bangun masa depan bersama Universitas Digital Indonesia.</p>
            </div>
            <a href="#" class="btn-putih">Informasi Pendaftaran ➜</a>
        </div>
    </section>
    <!-- AKHIR DAFTAR -->

    <!-- FOOTER -->
    <?php require_once dirname(__DIR__) . "/components/footer.php"; ?>
</body>
</html>