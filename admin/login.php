<?php
declare(strict_types=1);
session_start();
require_once dirname(__DIR__) . '/config/database.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id_admin, nama, username, password_hash FROM admin WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id_admin'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Username atau password tidak sesuai.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin - Universitas Digital Indonesia</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#eef3f8;font-family:Arial,sans-serif;color:#183047}
.card{width:min(92%,420px);background:#fff;padding:34px;border-radius:16px;box-shadow:0 12px 35px #17324d18}
h1{margin:0 0 8px;font-size:25px}p{color:#64748b;line-height:1.5}
label{display:block;margin:18px 0 7px;font-weight:600}input{width:100%;padding:13px;border:1px solid #cbd5e1;border-radius:8px;font-size:15px}
button{width:100%;margin-top:22px;padding:13px;border:0;border-radius:8px;background:#145da0;color:white;font-weight:700;font-size:15px;cursor:pointer}
.error{padding:11px;border-radius:8px;background:#fff0f0;color:#a32121}
a{color:#145da0;text-decoration:none}
</style>
</head>
<body>
<main class="card">
<h1>Login Admin</h1>
<p>Panel Sistem Informasi Akademik<br>Universitas Digital Indonesia</p>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" autocomplete="on">
<label for="username">Username</label>
<input id="username" name="username" required autocomplete="username">
<label for="password">Password</label>
<input id="password" name="password" type="password" required autocomplete="current-password">
<button type="submit">Masuk ke Dashboard</button>
</form>
<p><a href="../index.php">← Kembali ke website</a></p>
</main>
</body>
</html>
