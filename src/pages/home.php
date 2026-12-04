<?php
    require_once dirname(__DIR__) . '../../config/env.php';
    require_once dirname(__DIR__) . '../../config/database.php';

    // Mengambil semua data statistik
    $stmt_statistik = $pdo->query("SELECT * FROM statistik ORDER BY id DESC LIMIT 1");
    $data_statistik = $stmt_statistik->fetch(PDO::FETCH_ASSOC);

    $stmt_cerita = $pdo->query("SELECT * FROM cerita ORDER BY id DESC");
    $data_cerita = $stmt_cerita->fetchAll(PDO::FETCH_OBJ);

    // Penanganan jika DB kosong
    if (!$data_statistik) {
        $data_statistik = [
            'jumlah_fakultas' => 0,
            'jumlah_prodi' => 0,
            'jumlah_mahasiswa' => 0,
            'jumlah_dosen' => 0
        ];
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>/assets/css/home.css">
    <link rel="icon" type="image/png" href="<?= $_ENV['BASE_URL'] ?>/assets/image/Logo-UDI.png">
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
                        <span class="stat-number"><?= htmlspecialchars($data_statistik['jumlah_fakultas']) ?></span>
                        <span class="stat-label">Fakultas</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-number"><?= htmlspecialchars($data_statistik['jumlah_prodi']) ?></span>
                        <span class="stat-label">Program Studi</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-number"><?= htmlspecialchars($data_statistik['jumlah_mahasiswa']) ?>+</span>
                        <span class="stat-label">Mahasiswa Aktif</span>
                    </div>

                    <div class="stat-item">
                        <span class="stat-number"><?= htmlspecialchars($data_statistik['jumlah_dosen']) ?>+</span>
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
                            <?php if (!empty($data_cerita)) { ?>

                                <?php 
                                    foreach ($data_cerita as $data) {
                                ?>
                                <div class="col-card">
                                    <span><img src="<?= $_ENV['BASE_URL'] . '/uploads/cerita/' . $data->foto ?>" width="100" alt="image"></span>
                                    <h2><?= $data->nama ?></h2>
                                    <h3><?= $data->jabatan ?></h3>
                                    <p>"<?= $data->pesan ?>"</p>
                                </div>
                                <?php } ?>

                            <?php } else { ?>

                                <div class="col-empty">
                                    <h2>Belum Ada Cerita</h2>
                                    <p>Belum ada cerita yang ditampilkan saat ini.</p>
                                </div>
                            <?php } ?>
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

    <script src="<?= $_ENV['BASE_URL'] ?>/assets/js/home.js"></script>
</body>
</html>