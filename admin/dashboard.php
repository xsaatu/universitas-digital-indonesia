<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/auth/check.php';
require_once dirname(__DIR__) . '/config/database.php';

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
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin - UDI</title><style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;font-family:Arial,sans-serif;color:#183047}
header{background:#123f69;color:white;padding:20px 5%;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
header a{color:white}main{max-width:1100px;margin:35px auto;padding:0 20px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px}
.card{background:white;padding:22px;border-radius:12px;box-shadow:0 5px 18px #17324d0d}
.number{font-size:32px;font-weight:bold;color:#145da0;margin-top:12px}
.links{display:flex;gap:12px;flex-wrap:wrap;margin-top:25px}.links a{background:#145da0;color:white;padding:12px 16px;border-radius:8px;text-decoration:none}
small{color:#64748b}
</style></head><body>
<header><strong>UDI | Dashboard Admin</strong><span>Halo, <?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?> · <a href="logout.php">Keluar</a></span></header>
<main><h1>Dashboard</h1><p>Ringkasan data Sistem Informasi Akademik.</p>
<section class="grid">
<?php foreach ($counts as $label => $count): ?><article class="card"><small><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></small><div class="number"><?= number_format($count, 0, ',', '.') ?></div></article><?php endforeach; ?>
</section>
<div class="links"><a href="fakultas/index.php">Kelola Fakultas</a><a href="program_studi/index.php">Kelola Program Studi</a><a href="mahasiswa/index.php">Kelola Mahasiswa</a><a href="dosen/index.php">Kelola Dosen</a><a href="mata_kuliah/index.php">Kelola Mata Kuliah</a><a href="jadwal/index.php">Kelola Jadwal Kuliah</a><a href="tahun_akademik/index.php">Kelola Tahun Akademik</a><a href="krs/index.php">Kelola KRS</a><a href="nilai/index.php">Kelola Nilai</a><a href="transkrip/index.php">Transkrip Nilai</a><a href="khs/index.php">Kartu Hasil Studi (KHS)</a><a href="akun_mahasiswa/index.php">Akun Portal Mahasiswa</a><a href="../mahasiswa/login.php">Portal Mahasiswa</a><a href="../index.php">Lihat Website</a><a href="login.php">Halaman Login</a></div>
<p><small>Kelola data akademik melalui menu di atas.</small></p>
</main></body></html>
