<?php
declare(strict_types=1);
if(session_status()!==PHP_SESSION_ACTIVE) session_start();
require_once dirname(__DIR__).'/config/database.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nim=trim($_POST['nim']??''); $password=$_POST['password']??'';
  if($nim==='' || $password==='') $error='NIM dan password wajib diisi.';
  else {
    $q=$pdo->prepare("SELECT a.id_akun,m.id_mahasiswa,m.nim,m.nama_mahasiswa,a.password_hash FROM akun_mahasiswa a JOIN mahasiswa m ON m.id_mahasiswa=a.id_mahasiswa WHERE m.nim=:nim AND a.status='Aktif' AND m.status='Aktif' LIMIT 1");
    $q->execute(['nim'=>$nim]); $u=$q->fetch();
    if($u && password_verify($password,$u['password_hash'])){
      session_regenerate_id(true); $_SESSION['mahasiswa_id']=(int)$u['id_mahasiswa']; $_SESSION['mahasiswa_nim']=$u['nim']; $_SESSION['mahasiswa_nama']=$u['nama_mahasiswa'];
      header('Location: dashboard.php'); exit;
    } else $error='NIM atau password salah, atau akun belum aktif.';
  }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Mahasiswa</title><style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#eef3f8;font-family:Arial,sans-serif;color:#183047}.box{width:min(420px,92%);background:#fff;padding:30px;border-radius:14px;box-shadow:0 8px 30px #17324d12}h1{margin-top:0;color:#123f69}label{display:block;font-weight:bold;margin:14px 0 6px}input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:7px}button{width:100%;margin-top:20px;padding:12px;background:#145da0;color:#fff;border:0;border-radius:7px;cursor:pointer}.err{background:#fee2e2;color:#991b1b;padding:10px;border-radius:7px}.hint{color:#64748b;font-size:13px;line-height:1.5}a{color:#145da0}</style></head><body><section class="box"><h1>Portal Mahasiswa</h1><p>Masuk menggunakan NIM dan password yang kamu buat saat pendaftaran.</p><?php if($error):?><p class="err"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></p><?php endif;?><form method="post"><label for="nim">NIM</label><input id="nim" name="nim" required autocomplete="username" value="<?=htmlspecialchars($_POST['nim']??'',ENT_QUOTES,'UTF-8')?>"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"><button type="submit">Login</button></form><p class="hint">Belum memiliki akun? <a href="daftar.php">Buat akun di sini</a>. Akun langsung aktif setelah pendaftaran berhasil.</p><p><a href="../index.php">Kembali ke website</a></p></section></body></html>
