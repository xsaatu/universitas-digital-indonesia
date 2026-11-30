<?php
    require_once dirname(__DIR__, 2) . '/config/env.php';

    $data_card = array(
        ["image" => "kelas.jpg", "icon" => "🎓", "judul" => "Ruang Kuliah Modern", "text" => "Ruang kuliah yang nyaman dengan fasilitas multimedia."],

        ["image" => "perpus.jpg", "icon" => "📖", "judul" => "Perpustakaan Digital", "text" => "Akses literatur lengkap dengan teknologi terkini."],

        ["image" => "lab.jpg", "icon" => "💻", "judul" => "Laboratorium Lengkap", "text" => "Lab komputer dan lab khusus untuk berbagai prodi."],

        ["image" => "sport.jpg", "icon" => "🏋️", "judul" => "Sarana Olahraga", "text" => "Fasilitas olahraga untuk menjaga kesehatan."],

        ["image" => "lounge.jpg", "icon" => "👥", "judul" => "Student Lounge", "text" => "Ruang santai untuk berdiskusi dan bersosialisasi."],

        ["image" => "asrama.jpg", "icon" => "🏠", "judul" => "Asrama Mahasiswa", "text" => "Hunian nyaman dan aman untuk mahasiswa."],

        ["image" => "kantin.jpg", "icon" => "🍴", "judul" => "Kantin", "text" => "Pilihan makanan beragam dengan harga terjangkau."],

        ["image" => "klinik.jpg", "icon" => "🏥", "judul" => "Poliklinik kampus", "text" => "Layanan kesehatan untuk seluruh civitas."],
    );
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas</title>
    <link rel="stylesheet" href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/css/fasilitas.css">
    <link rel="icon" type="image/png" href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/image/Logo-UDI.png">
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
                    <h1 class="text-hero">Fasilitas <span>Kampus</span></h1>
                    <h2 class="text-hero2">Universitas Digital Indonesia menyediakan berbagai fasilitas modern untuk mendukung proses belajar, penelitian, dan aktivitas mahasiswa.</h2>
                </div>
            </div>
            <div class="garis-hero"></div>
        </div>
    </section>
    <!-- AKHIR HERO -->

    <!-- AWAL FASILITAS -->
    <section class="fasilitas" id="fasilitas">
        <div class="fas-container">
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
                            <span class="card-icon"><?= $data['icon'] ?></span>
                            <h2><?= $data['judul'] ?></h2>
                            <p><?= $data['text'] ?></p>
                        </div>
                    </div>

                <?php } ?>

            </div>
        </div>
    </section>
    <!-- AKHIR FASILITAS -->

    <!-- AWAL KOMITMEN -->
    <section class="komitmen">
        <div class="komitmen-container">
            <div class="col-gambar">
                <img src="<?= $_ENV['BASE_URL'] . "/assets/image/fasilitas/banner.jpg" ?>" alt="kampus">
            </div>
            <div class="col-teks">
                <h2>Dengan fasilitas lengkap, kami berkomitmen untuk memberikan pengalaman pendidikan terbaik bagi Anda.</h2>
            </div>
            <a href="#" class="btn-komitmen">Jelajahi Kampus ➜</a>
        </div>
    </section>
    <!-- AKHIR KOMITMEN -->

    <!-- FOOTER -->
    <?php require_once dirname(__DIR__) . "/components/footer.php"; ?>
</body>
</html>
