<?php
declare(strict_types=1);
session_start();
require_once dirname(__DIR__) . '/config/database.php';

$count = (int) $pdo->query('SELECT COUNT(*) FROM admin')->fetchColumn();
$message = '';
$error = '';

if ($count > 0) {
    http_response_code(403);
    exit('Akun admin sudah tersedia. Demi keamanan, hapus file setup_admin.php dari folder admin.');
}

if (empty($_SESSION['setup_token'])) {
    $_SESSION['setup_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['setup_token'], $_POST['token'] ?? '')) {
        $error = 'Permintaan tidak valid. Muat ulang halaman.';
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($nama === '' || $username === '' || strlen($password) < 8) {
            $error = 'Lengkapi semua data. Password minimal 8 karakter.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO admin (nama, username, password_hash) VALUES (:nama, :username, :hash)');
                $stmt->execute([
                    'nama' => $nama,
                    'username' => $username,
                    'hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);
                $message = 'Akun admin berhasil dibuat. Sekarang hapus file setup_admin.php, lalu login.';
            } catch (PDOException $e) {
                $error = 'Gagal membuat akun. Pastikan username belum digunakan.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Setup Admin</title><style>
*{box-sizing:border-box}body{font-family:Arial,sans-serif;background:#eef3f8;color:#183047;min-height:100vh;display:grid;place-items:center;margin:0}
.card{background:white;padding:32px;border-radius:15px;width:min(92%,440px);box-shadow:0 12px 35px #17324d18}
label{display:block;font-weight:600;margin:16px 0 7px}input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px}
button{width:100%;padding:13px;margin-top:22px;border:0;border-radius:8px;background:#145da0;color:white;font-weight:bold}
.notice{padding:12px;background:#e8f8ee;color:#176536;border-radius:8px}.error{padding:12px;background:#fff0f0;color:#a32121;border-radius:8px}
</style></head><body><main class="card">
<h2>Buat Akun Admin Pertama</h2><p>Gunakan password yang kuat dan jangan bagikan kepada orang lain.</p>
<?php if ($message): ?><p class="notice"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><p><a href="login.php">Ke halaman login</a></p><?php else: ?>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['setup_token'], ENT_QUOTES, 'UTF-8') ?>">
<label>Nama Admin</label><input name="nama" required maxlength="100">
<label>Username</label><input name="username" required maxlength="50" autocomplete="username">
<label>Password (minimal 8 karakter)</label><input name="password" type="password" required minlength="8" autocomplete="new-password">
<button type="submit">Buat Akun Admin</button>
</form><?php endif; ?></main></body></html>
