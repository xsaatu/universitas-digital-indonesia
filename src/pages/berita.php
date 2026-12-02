<?php
    require_once dirname(__DIR__) . "../../config/env.php";

    $data_card = array(
        ["image" => "kelas.jpg", "icon" => "🎓", "judul" => "Ruang Kuliah Modern", "text" => "Ruang kuliah yang nyaman dengan berita multimedia."],

        ["image" => "perpus.jpg", "icon" => "📖", "judul" => "Perpustakaan Digital", "text" => "Akses literatur lengkap dengan teknologi terkini."],

        ["image" => "lab.jpg", "icon" => "💻", "judul" => "Laboratorium Lengkap", "text" => "Lab komputer dan lab khusus untuk berbagai prodi."],

        ["image" => "sport.jpg", "icon" => "🏋️", "judul" => "Sarana Olahraga", "text" => "Fasilitas olahraga untuk menjaga kesehatan."],

        ["image" => "lounge.jpg", "icon" => "👥", "judul" => "Student Lounge", "text" => "Ruang santai untuk berdiskusi dan bersosialisasi."],

        ["image" => "asrama.jpg", "icon" => "🏠", "judul" => "Asrama Mahasiswa", "text" => "Hunian nyaman dan aman untuk mahasiswa."],

    );
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?> /assets/css/berita.css">
    <link rel="icon" type="image/png" href="<?= $_ENV['BASE_URL'] ?> /assets/image/Logo-UDI.png">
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
                    <h1 class="text-hero">Berita</h1>
                    <h2 class="text-hero2">Informasi terbaru seputar kegiatan, prestasi, dan perkembangan di UDI.</h2>
                </div>
            </div>
        </div>
    </section>
    <!-- AKHIR HERO -->

    <!-- AWAL BERITA -->
    <section class="berita" id="berita">
        <div class="berita-container">
            <div class="row-bar">
                <div class="col">
                    <button class="category-badge active">Semua</button>
                    <button class="category-badge">Akademik</button>
                    <button class="category-badge">Kegiatan</button>
                </div>
                <div class="col">
                    <input type="search" name="search" id="search" placeholder="🔍 Search artikel">
                </div>
            </div>
            <div class="row-card">
                <?php 
                    foreach ($data_card as $data) 
                    {
                ?>
                    <div class="col-card">
                        <div class="card-gambar">
                            <img src="<?= $_ENV['BASE_URL'] . "/assets/image/fasilitas/" . $data['image'] ?>" alt="image">
                        </div>
                        <div class="card-isi">
                            <!-- <span class="card-tanggal">📅 <?= date("d M Y", strtotime($data['tanggal'])) ?></span> -->
                            <h2><?= $data['judul'] ?></h2>
                            <p><?= $data['text'] ?></p>
                            <a href="" class="btn-baca">Baca Selengkapnya ➜</a>
                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>
    </section>
    <!-- AKHIR BERITA -->

    <!-- FOOTER -->
    <?php require_once dirname(__DIR__) . "/components/footer.php"; ?>
</body>
</html>