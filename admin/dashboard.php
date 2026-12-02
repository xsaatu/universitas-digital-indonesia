<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/auth/check.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/env.php';

$counts = [];
foreach ([
    'Mahasiswa' => 'mahasiswa',
    'Dosen' => 'dosen',
    'Fakultas' => 'fakultas',
    'Program Studi' => 'program_studi',
    'Mata Kuliah' => 'mata_kuliah',
    'Jadwal Kuliah' => 'jadwal_kuliah',
    'Tahun Akademik' => 'tahun_akademik',
    'KRS' => 'krs',
    'Nilai' => 'nilai',
] as $label => $table) {
    $counts[$label] = (int) $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - UDI</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?> /assets/css/admin/dashboard.css">
</head>

<body>
    <header>
        <strong>UDI | Dashboard Admin</strong>

        <span>Halo, <?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?> · <a href="logout.php">Keluar</a></span>
    </header>
    <main>

        <h1>Dashboard</h1>

        <p>
            Ringkasan data Sistem Informasi Akademik.
        </p>

        <section class="grid">

            <?php foreach ($counts as $label => $count): ?>

                <article class="card">
                    <small><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></small>

                    <div class="number">
                        <?= number_format($count, 0, ',', '.') ?>
                    </div>
                </article>

            <?php endforeach; ?>

        </section>

        <div class="links">
            <a href="fakultas/index.php">Kelola Fakultas</a>

            <a href="../index.php">Lihat Website</a>

            <a href="login.php"> Halaman Login</a>
        </div>
    </main>
</body>
</html>
