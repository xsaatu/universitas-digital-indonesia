<?php
    require_once dirname(__DIR__) . "../../config/env.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?> /assets/css/fasilitas.css">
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
                    <span class="hero-badge">🏛️ Fasilitas</span>
                </div>
            </div>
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

                <div class="col-card">
                    <div class="card-gambar">
                        <img src="assets/image/ruang-kuliah.png" alt="image">
                    </div>
                    <div class="card-isi">
                        <span class="card-icon">🎓</span>
                        <h2>Ruang Kuliah Modern</h2>
                        <p>Ruang kuliah yang nyaman dengan fasilitas multimedia.</p>
                        <a href="#" class="btn-panah">➜</a>
                    </div>
                </div>

                <div class="col-card">
                    <div class="card-gambar">
                        <img src="assets/image/perpustakaan.png" alt="image">
                    </div>
                    <div class="card-isi">
                        <span class="card-icon">📖</span>
                        <h2>Perpustakaan Digital</h2>
                        <p>Akses literatur lengkap dengan teknologi terkini.</p>
                        <a href="#" class="btn-panah">➜</a>
                    </div>
                </div>

                <div class="col-card">
                    <div class="card-gambar">
                        <img src="assets/image/laboratorium.png" alt="image">
                    </div>
                    <div class="card-isi">
                        <span class="card-icon">💻</span>
                        <h2>Laboratorium Lengkap</h2>
                        <p>Lab komputer dan lab khusus untuk berbagai prodi.</p>
                        <a href="#" class="btn-panah">➜</a>
                    </div>
                </div>

                <div class="col-card">
                    <div class="card-gambar">
                        <img src="assets/image/olahraga.png" alt="image">
                    </div>
                    <div class="card-isi">
                        <span class="card-icon">🏋️</span>
                        <h2>Sarana Olahraga</h2>
                        <p>Fasilitas olahraga untuk menjaga kesehatan.</p>
                        <a href="#" class="btn-panah">➜</a>
                    </div>
                </div>

                <div class="col-card">
                    <div class="card-gambar">
                        <img src="assets/image/student-lounge.png" alt="image">
                    </div>
                    <div class="card-isi">
                        <span class="card-icon">👥</span>
                        <h2>Student Lounge</h2>
                        <p>Ruang santai untuk berdiskusi dan bersosialisasi.</p>
                        <a href="#" class="btn-panah">➜</a>
                    </div>
                </div>

                <div class="col-card">
                    <div class="card-gambar">
                        <img src="assets/image/asrama.png" alt="image">
                    </div>
                    <div class="card-isi">
                        <span class="card-icon">🏠</span>
                        <h2>Asrama Mahasiswa</h2>
                        <p>Hunian nyaman dan aman untuk mahasiswa.</p>
                        <a href="#" class="btn-panah">➜</a>
                    </div>
                </div>

                <div class="col-card">
                    <div class="card-gambar">
                        <img src="assets/image/kantin.png" alt="image">
                    </div>
                    <div class="card-isi">
                        <span class="card-icon">🍴</span>
                        <h2>Kantin &amp; Food Court</h2>
                        <p>Pilihan makanan beragam dengan harga terjangkau.</p>
                        <a href="#" class="btn-panah">➜</a>
                    </div>
                </div>

                <div class="col-card">
                    <div class="card-gambar">
                        <img src="assets/image/poliklinik.png" alt="image">
                    </div>
                    <div class="card-isi">
                        <span class="card-icon">🏥</span>
                        <h2>Poliklinik Kampus</h2>
                        <p>Layanan kesehatan untuk seluruh civitas.</p>
                        <a href="#" class="btn-panah">➜</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- AKHIR FASILITAS -->

    <!-- AWAL KOMITMEN -->
    <section class="komitmen">
        <div class="komitmen-container">
            <div class="col-gambar">
                <img src="assets/image/kampus-ilustrasi.png" alt="kampus">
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