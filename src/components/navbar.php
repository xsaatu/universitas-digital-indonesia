<link rel="stylesheet" href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/css/navbar.css?v=20261201-2">

<?php
    require_once dirname(__DIR__, 2) . '/config/env.php';
?>

<nav class="navbar">
    <div class="container">
        <div class="row" style="margin: 0;">
            <div class="col">
                <img src="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/image/Logo-UDI-v2.png" class="logo1" alt="Logo Universitas">
                <img src="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/image/Logo-UDI.png" class="logo2" alt="Logo Universitas">
            </div>

            <div class="col">
                <span class="nama">UNIVERSITAS DIGITAL INDONESIA</span> <br>
                <span class="slogan">Bersama Membangun Masa Depan</span>
            </div>
        </div>
        <div class="nav-menu">
            <ul class="menu" id="menu">
                <li><a href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/index.php">Beranda</a></li>
                <li><a href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/src/pages/fakultas.php">Fakultas</a></li>
                <li><a href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/src/pages/fasilitas.php">Fasilitas</a></li>
                <li><a href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/src/pages/berita.php">Berita</a></li>
            </ul>
        </div>
        <div class="nav-actions">
            <a class="nav-register" href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/mahasiswa/daftar.php">Buat Akun</a>
            <a class="nav-login" href="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/masuk.php">Masuk</a>
        </div>
        <div class="button" id="hamburger">
            <span>&#9776;</span>
        </div>
    </div>
</nav>

<script src="<?= rtrim($_ENV['BASE_URL'] ?? '', '/') ?>/assets/js/navbar.js"></script>