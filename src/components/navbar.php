<link rel="stylesheet" href="assets/css/navbar.css">

<?php
    require_once __DIR__ . '../../../config.php';
?>

<nav class="navbar">
    <div class="container">
        <div class="row" style="margin: 0;">
            <div class="col">
                <img src="assets/image/logo-bsi.png" alt="Logo Universitas">
            </div>

            <div class="col">
                <span class="nama">UNIVERSITAS DIGITAL INDONESIA</span> <br>
                <span class="slogan">Bersama Membangun Masa Depan</span>
            </div>
        </div>
        <div class="nav-menu">
            <ul class="menu" id="menu">
                <li><a href="<?= $_ENV['BASE_URL'] ?>/pages/home.php">Beranda</a></li>
                <li><a href="/universitas/pages/fakultas.php">Fakultas</a></li>
                <li><a href="/universitas/pages/berita.php">Berita</a></li>
                <li><a href="/universitas/pages/agenda.php">Agenda</a></li>
                <li><a href="/universitas/pages/fasilitas.php">Fasilitas</a></li>
            </ul>
        </div>
        <div class="button" id="hamburger">
            <span>&#9776;</span>
        </div>
    </div>
</nav>

<script src="assets/js/navbar.js"></script>