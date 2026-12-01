<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/auth/check.php';require_once dirname(__DIR__,2).'/config/database.php';
if(session_status()!==PHP_SESSION_ACTIVE)session_start();
if(empty($_SESSION['csrf_akun']))$_SESSION['csrf_akun']=bin2hex(random_bytes(32));
$msg='';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf_akun'],$_POST['csrf']??''))$err='Permintaan tidak valid. Muat ulang halaman.';
 else{
  $id=filter_var($_POST['id_mahasiswa']??null,FILTER_VALIDATE_INT);$pw=$_POST['password']??'';
  if(!$id || strlen($pw)<8)$err='Pilih mahasiswa dan gunakan password minimal 8 karakter.';
  else{
   $check=$pdo->prepare("SELECT id_akun FROM akun_mahasiswa WHERE id_mahasiswa=:id");$check->execute(['id'=>$id]);$exists=$check->fetchColumn();
   if($exists){$q=$pdo->prepare("UPDATE akun_mahasiswa SET password_hash=:hash,status='Aktif' WHERE id_mahasiswa=:id");}
   else{$q=$pdo->prepare("INSERT INTO akun_mahasiswa(id_mahasiswa,password_hash,status) VALUES(:id,:hash,'Aktif')");}
   $q->execute(['id'=>$id,'hash'=>password_hash($pw,PASSWORD_DEFAULT)]);$msg=$exists?'Password akun berhasil diperbarui.':'Akun mahasiswa berhasil dibuat.';
  }
 }
}
$students=$pdo->query("SELECT m.id_mahasiswa,m.nim,m.nama_mahasiswa,a.status AS akun_status FROM mahasiswa m LEFT JOIN akun_mahasiswa a ON a.id_mahasiswa=m.id_mahasiswa ORDER BY m.nama_mahasiswa")->fetchAll();
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Akun Portal Mahasiswa</title><style>body{font-family:Arial;background:#f1f5f9;color:#183047;margin:0}header{background:#123f69;color:#fff;padding:18px 5%}header a{color:#fff}main{max-width:1000px;margin:25px auto;padding:0 18px}.panel{background:white;padding:20px;border-radius:12px;margin:15px 0}label{display:block;margin:10px 0 5px;font-weight:bold}select,input{padding:10px;border:1px solid #cbd5e1;border-radius:7px;min-width:260px}button{padding:10px 15px;background:#145da0;color:white;border:0;border-radius:7px}table{border-collapse:collapse;width:100%}td,th{text-align:left;padding:10px;border-bottom:1px solid #e2e8f0}.ok{color:#166534}.err{color:#991b1b}.hint{color:#64748b;font-size:13px}</style></head><body><header><b>UDI | Pengelolaan Akun Mahasiswa</b> · <a href="../dashboard.php">Dashboard</a></header><main><h1>Akun Portal Mahasiswa</h1><section class="panel"><h2>Buat / Reset Password</h2><?php if($msg):?><p class="ok"><?=htmlspecialchars($msg)?></p><?php endif;?><?php if($err):?><p class="err"><?=htmlspecialchars($err)?></p><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['csrf_akun'])?>"><label>Mahasiswa</label><select name="id_mahasiswa" required><option value="">-- Pilih mahasiswa --</option><?php foreach($students as $s):?><option value="<?=$s['id_mahasiswa']?>"><?=htmlspecialchars($s['nim'].' - '.$s['nama_mahasiswa'])?></option><?php endforeach;?></select><label>Password baru</label><input type="password" name="password" minlength="8" required autocomplete="new-password"><p class="hint">Minimal 8 karakter. Sampaikan password kepada mahasiswa melalui jalur yang aman.</p><button type="submit">Simpan Akun</button></form></section><section class="panel"><h2>Daftar Akun</h2><table><thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Status Akun</th></tr></thead><tbody><?php foreach($students as $s):?><tr><td><?=htmlspecialchars($s['nim'])?></td><td><?=htmlspecialchars($s['nama_mahasiswa'])?></td><td><?=htmlspecialchars($s['akun_status']??'Belum dibuat')?></td></tr><?php endforeach;?></tbody></table></section></main></body></html>
