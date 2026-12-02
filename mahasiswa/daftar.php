<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once dirname(__DIR__) . '/config/database.php';

if (empty($_SESSION['csrf_daftar'])) $_SESSION['csrf_daftar'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_daftar'];
$error = '';
$success = '';
$prodis = $pdo->query('SELECT id_prodi, nama_prodi, jenjang FROM program_studi ORDER BY nama_prodi')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $nim = trim((string)($_POST['nim'] ?? ''));
        $nama = trim((string)($_POST['nama'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $jk = (string)($_POST['jk'] ?? '');
        $tgl = trim((string)($_POST['tgl'] ?? ''));
        $prodi = filter_var($_POST['id_prodi'] ?? '', FILTER_VALIDATE_INT);
        $angkatan = filter_var($_POST['angkatan'] ?? '', FILTER_VALIDATE_INT);
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['konfirmasi'] ?? '');

        if ($nim === '' || strlen($nim) > 25 || $nama === '' || strlen($nama) > 120 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120 ||
            !$prodi || !$angkatan || $angkatan < 2000 || $angkatan > 2155 ||
            !in_array($jk, ['L','P'], true) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl) ||
            !checkdate((int)substr($tgl,5,2), (int)substr($tgl,8,2), (int)substr($tgl,0,4))) {
            $error = 'Periksa kembali seluruh data. Pastikan semua kolom terisi dengan benar.';
        } elseif (strlen($password) < 8) {
            $error = 'Password minimal 8 karakter.';
        } elseif ($password !== $confirm) {
            $error = 'Konfirmasi password tidak sama.';
        } else {
            $q = $pdo->prepare('SELECT COUNT(*) FROM program_studi WHERE id_prodi = ?');
            $q->execute([$prodi]);
            if (!(int)$q->fetchColumn()) {
                $error = 'Program studi tidak ditemukan.';
            } else {
                try {
                    $pdo->beginTransaction();
                    $q = $pdo->prepare("INSERT INTO mahasiswa(nim,id_prodi,nama_mahasiswa,jenis_kelamin,tanggal_lahir,email,angkatan,status) VALUES(?,?,?,?,?,?,?,'Aktif')");
                    $q->execute([$nim,$prodi,$nama,$jk,$tgl,$email,$angkatan]);
                    $idMahasiswa = (int)$pdo->lastInsertId();
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $q = $pdo->prepare("INSERT INTO akun_mahasiswa(id_mahasiswa,password_hash,status) VALUES(?,?,'Aktif')");
                    $q->execute([$idMahasiswa,$hash]);
                    $pdo->commit();
                    $success = 'Akun berhasil dibuat! Silakan masuk menggunakan NIM dan password yang kamu daftarkan.';
                    $_POST = [];
                } catch (PDOException $e) {
                    if ($pdo->inTransaction()) $pdo->rollBack();
                    $error = $e->getCode() === '23000'
                        ? 'NIM atau email sudah terdaftar. Periksa kembali atau gunakan data lain.'
                        : 'Pendaftaran gagal. Pastikan database sudah diperbarui dan coba lagi.';
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) $pdo->rollBack();
                    $error = 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.';
                }
            }
        }
    }
}
function h_daftar($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Buat Akun Mahasiswa - UDI</title><style>
*{box-sizing:border-box}body{margin:0;background:#f2f6fb;font-family:Arial,sans-serif;color:#183047}.top{background:#123f69;color:#fff;padding:18px 5%}.top a{color:#fff;text-decoration:none}.wrap{max-width:800px;margin:32px auto;padding:0 18px}.card{background:#fff;border-radius:16px;padding:28px;box-shadow:0 10px 35px #17324d12}h1{margin:0 0 8px;color:#123f69}.muted{color:#64748b;line-height:1.5}.grid{display:grid;grid-template-columns:1fr 1fr;gap:15px}label{display:block;font-weight:600;font-size:14px;margin:14px 0 7px}input,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;background:white}button{margin-top:22px;padding:13px 20px;background:#1769c2;color:white;border:0;border-radius:8px;font-weight:700;cursor:pointer;width:100%}.notice{padding:12px;border-radius:8px;margin:16px 0;line-height:1.5}.ok{background:#dcfce7;color:#166534}.err{background:#fee2e2;color:#991b1b}.foot{margin-top:18px;text-align:center}.foot a{color:#1769c2}@media(max-width:600px){.grid{grid-template-columns:1fr}.card{padding:20px}}
</style></head><body>
<header class="top"><b>UNIVERSITAS DIGITAL INDONESIA</b> · <a href="../index.php">Kembali ke website</a></header>
<main class="wrap"><section class="card"><h1>Buat Akun Mahasiswa</h1><p class="muted">Isi formulir berikut untuk membuat akun portal mahasiswa. Setelah pendaftaran berhasil, akun langsung aktif dan bisa digunakan untuk masuk.</p>
<?php if($success):?><div class="notice ok"><?=h_daftar($success)?> <a href="login.php">Masuk sekarang</a></div><?php endif;?>
<?php if($error):?><div class="notice err"><?=h_daftar($error)?></div><?php endif;?>
<form method="post" autocomplete="on"><input type="hidden" name="csrf" value="<?=h_daftar($csrf)?>">
<div class="grid">
<div><label for="nim">NIM</label><input id="nim" name="nim" maxlength="25" required value="<?=h_daftar($_POST['nim']??'')?>" placeholder="Masukkan NIM"></div>
<div><label for="nama">Nama lengkap</label><input id="nama" name="nama" maxlength="120" required value="<?=h_daftar($_POST['nama']??'')?>"></div>
<div><label for="email">Email aktif</label><input id="email" type="email" name="email" maxlength="120" required value="<?=h_daftar($_POST['email']??'')?>"></div>
<div><label for="jk">Jenis kelamin</label><select id="jk" name="jk" required><option value="">Pilih</option><option value="L" <?=($_POST['jk']??'')==='L'?'selected':''?>>Laki-laki</option><option value="P" <?=($_POST['jk']??'')==='P'?'selected':''?>>Perempuan</option></select></div>
<div><label for="tgl">Tanggal lahir</label><input id="tgl" type="date" name="tgl" required value="<?=h_daftar($_POST['tgl']??'')?>"></div>
<div><label for="prodi">Program studi</label><select id="prodi" name="id_prodi" required><option value="">Pilih program studi</option><?php foreach($prodis as $p):?><option value="<?=$p['id_prodi']?>" <?=(string)($_POST['id_prodi']??'')===(string)$p['id_prodi']?'selected':''?>><?=h_daftar($p['jenjang'].' - '.$p['nama_prodi'])?></option><?php endforeach;?></select></div>
<div><label for="angkatan">Tahun angkatan</label><input id="angkatan" type="number" name="angkatan" min="2000" max="2155" required value="<?=h_daftar($_POST['angkatan']??date('Y'))?>"></div>
<div><label for="password">Buat password</label><input id="password" type="password" name="password" minlength="8" required autocomplete="new-password"></div>
<div><label for="konfirmasi">Konfirmasi password</label><input id="konfirmasi" type="password" name="konfirmasi" minlength="8" required autocomplete="new-password"></div>
</div><button type="submit">Buat Akun Sekarang</button></form>
<p class="foot muted">Sudah memiliki akun? <a href="login.php">Masuk ke portal mahasiswa</a></p></section></main></body></html>
