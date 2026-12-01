<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
if (empty($_SESSION['csrf_jadwal'])) $_SESSION['csrf_jadwal'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_jadwal']; $error = ''; $success = $_SESSION['flash_jadwal'] ?? ''; unset($_SESSION['flash_jadwal']);
function h_jadwal($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$hariList = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT); $editData = null;
if ($editId) { $st=$pdo->prepare('SELECT * FROM jadwal_kuliah WHERE id_jadwal=:id'); $st->execute(['id'=>$editId]); $editData=$st->fetch(); if(!$editData)$error='Data jadwal tidak ditemukan.'; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $token=$_POST['csrf_token']??'';
 if(!is_string($token)||!hash_equals($csrf,$token)) $error='Permintaan tidak valid. Muat ulang halaman.';
 else {
  $action=$_POST['action']??'';
  if($action==='save') {
   $id=filter_var($_POST['id_jadwal']??'',FILTER_VALIDATE_INT); $mk=filter_var($_POST['id_mk']??'',FILTER_VALIDATE_INT); $dosen=filter_var($_POST['id_dosen']??'',FILTER_VALIDATE_INT); $tahun=filter_var($_POST['id_tahun_akademik']??'',FILTER_VALIDATE_INT);
   $hari=(string)($_POST['hari']??''); $mulai=(string)($_POST['jam_mulai']??''); $selesai=(string)($_POST['jam_selesai']??''); $ruang=trim((string)($_POST['ruang']??''));
   if(!$mk||!$dosen||!$tahun||!in_array($hari,$hariList,true)||!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$mulai)||!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$selesai)) $error='Semua pilihan wajib diisi dan format jam harus benar.';
   elseif($selesai<=$mulai) $error='Jam selesai harus setelah jam mulai.';
   elseif(strlen($ruang)>30) $error='Nama ruang maksimal 30 karakter.';
   else {
    $valid=$pdo->prepare('SELECT (SELECT COUNT(*) FROM mata_kuliah WHERE id_mk=:mk)+(SELECT COUNT(*) FROM dosen WHERE id_dosen=:d)+(SELECT COUNT(*) FROM tahun_akademik WHERE id_tahun_akademik=:t)'); $valid->execute(['mk'=>$mk,'d'=>$dosen,'t'=>$tahun]);
    if((int)$valid->fetchColumn()!==3) $error='Mata kuliah, dosen, atau tahun akademik tidak ditemukan.';
    else { try { $params=['mk'=>$mk,'dosen'=>$dosen,'tahun'=>$tahun,'hari'=>$hari,'mulai'=>$mulai.':00','selesai'=>$selesai.':00','ruang'=>$ruang!==''?$ruang:null];
      if($id){$params['id']=$id;$st=$pdo->prepare('UPDATE jadwal_kuliah SET id_mk=:mk,id_dosen=:dosen,id_tahun_akademik=:tahun,hari=:hari,jam_mulai=:mulai,jam_selesai=:selesai,ruang=:ruang WHERE id_jadwal=:id');$st->execute($params);$_SESSION['flash_jadwal']='Jadwal berhasil diperbarui.';}
      else{$st=$pdo->prepare('INSERT INTO jadwal_kuliah(id_mk,id_dosen,id_tahun_akademik,hari,jam_mulai,jam_selesai,ruang) VALUES(:mk,:dosen,:tahun,:hari,:mulai,:selesai,:ruang)');$st->execute($params);$_SESSION['flash_jadwal']='Jadwal berhasil ditambahkan.';}
      header('Location: index.php');exit;
     } catch(PDOException $e){$error='Jadwal gagal disimpan. Periksa data dan database.';}
    }
   }
   $editData=['id_jadwal'=>$id?:'','id_mk'=>$mk?:'','id_dosen'=>$dosen?:'','id_tahun_akademik'=>$tahun?:'','hari'=>$hari,'jam_mulai'=>$mulai,'jam_selesai'=>$selesai,'ruang'=>$ruang];
  } elseif($action==='delete') { $id=filter_var($_POST['id_jadwal']??'',FILTER_VALIDATE_INT); if(!$id)$error='ID jadwal tidak valid.'; else {try{$st=$pdo->prepare('DELETE FROM jadwal_kuliah WHERE id_jadwal=:id');$st->execute(['id'=>$id]);$_SESSION['flash_jadwal']=$st->rowCount()?'Jadwal berhasil dihapus.':'Jadwal tidak ditemukan.';header('Location: index.php');exit;}catch(PDOException $e){$error='Jadwal tidak dapat dihapus karena sudah digunakan pada KRS mahasiswa.';}} }
 }
}
$mkList=$pdo->query('SELECT id_mk,kode_mk,nama_mk FROM mata_kuliah ORDER BY nama_mk')->fetchAll();
$dosenList=$pdo->query('SELECT id_dosen,nidn,nama_dosen FROM dosen ORDER BY nama_dosen')->fetchAll();
$tahunList=$pdo->query('SELECT id_tahun_akademik,tahun,semester,status FROM tahun_akademik ORDER BY tahun DESC,semester')->fetchAll();
$rows=$pdo->query('SELECT j.id_jadwal,j.hari,j.jam_mulai,j.jam_selesai,j.ruang,m.kode_mk,m.nama_mk,d.nama_dosen,t.tahun,t.semester FROM jadwal_kuliah j JOIN mata_kuliah m ON m.id_mk=j.id_mk JOIN dosen d ON d.id_dosen=j.id_dosen JOIN tahun_akademik t ON t.id_tahun_akademik=j.id_tahun_akademik ORDER BY FIELD(j.hari,"Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"),j.jam_mulai')->fetchAll();
$v=fn($k,$default='')=>h_jadwal($editData[$k]??$default);
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Jadwal Kuliah - UDI</title><style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}header a{color:#fff}main{max-width:1200px;margin:32px auto;padding:0 20px}.panel{background:#fff;border-radius:12px;padding:22px;margin-top:18px;box-shadow:0 5px 18px #17324d0d}.form{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;align-items:end}label{display:block;font-weight:600;margin-bottom:7px}input,select{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:8px;background:#fff}button,.btn{display:inline-block;border:0;border-radius:8px;padding:10px 14px;background:#145da0;color:#fff;text-decoration:none;cursor:pointer}.danger{background:#b42318}.muted{background:#64748b}.msg{padding:12px;border-radius:8px;background:#e0f2fe;margin:12px 0}.err{background:#fee2e2;color:#991b1b}.tablewrap{overflow-x:auto}table{border-collapse:collapse;width:100%;min-width:900px}th,td{text-align:left;padding:11px;border-bottom:1px solid #e2e8f0}th{background:#f8fafc}form.inline{display:inline}@media(max-width:600px){main{margin:20px auto}}
</style></head><body><header><strong>UDI | Kelola Jadwal Kuliah</strong><span><a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header><main><h1>Data Jadwal Kuliah</h1><p>Tambah, ubah, dan hapus jadwal perkuliahan.</p>
<?php if($success):?><div class="msg"><?=h_jadwal($success)?></div><?php endif;?><?php if($error):?><div class="msg err"><?=h_jadwal($error)?></div><?php endif;?>
<section class="panel"><h2><?=$editData?'Edit Jadwal':'Tambah Jadwal'?></h2>
<?php if(!$mkList||!$dosenList||!$tahunList):?><p>Isi data Mata Kuliah, Dosen, dan Tahun Akademik terlebih dahulu sebelum membuat jadwal.</p><?php else:?>
<form method="post" class="form"><input type="hidden" name="csrf_token" value="<?=h_jadwal($csrf)?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id_jadwal" value="<?=$v('id_jadwal')?>">
<div><label>Mata Kuliah</label><select name="id_mk" required><option value="">Pilih mata kuliah</option><?php foreach($mkList as $x):?><option value="<?=$x['id_mk']?>" <?=$v('id_mk')==$x['id_mk']?'selected':''?>><?=h_jadwal($x['kode_mk'].' - '.$x['nama_mk'])?></option><?php endforeach;?></select></div>
<div><label>Dosen</label><select name="id_dosen" required><option value="">Pilih dosen</option><?php foreach($dosenList as $x):?><option value="<?=$x['id_dosen']?>" <?=$v('id_dosen')==$x['id_dosen']?'selected':''?>><?=h_jadwal($x['nama_dosen'].' ('.$x['nidn'].')')?></option><?php endforeach;?></select></div>
<div><label>Tahun Akademik</label><select name="id_tahun_akademik" required><option value="">Pilih tahun akademik</option><?php foreach($tahunList as $x):?><option value="<?=$x['id_tahun_akademik']?>" <?=$v('id_tahun_akademik')==$x['id_tahun_akademik']?'selected':''?>><?=h_jadwal($x['tahun'].' - '.$x['semester'].' ('.$x['status'].')')?></option><?php endforeach;?></select></div>
<div><label>Hari</label><select name="hari" required><option value="">Pilih hari</option><?php foreach($hariList as $x):?><option <?=$v('hari')===$x?'selected':''?>><?=$x?></option><?php endforeach;?></select></div>
<div><label>Jam Mulai</label><input type="time" name="jam_mulai" value="<?=$v('jam_mulai')?>" required></div><div><label>Jam Selesai</label><input type="time" name="jam_selesai" value="<?=$v('jam_selesai')?>" required></div><div><label>Ruang</label><input name="ruang" maxlength="30" value="<?=$v('ruang')?>" placeholder="Contoh: R.201"></div>
<div><button type="submit">Simpan Jadwal</button> <?php if($editData):?><a class="btn muted" href="index.php">Batal</a><?php endif;?></div></form><?php endif;?></section>
<section class="panel"><h2>Daftar Jadwal</h2><div class="tablewrap"><table><thead><tr><th>No</th><th>Hari</th><th>Waktu</th><th>Kode MK</th><th>Mata Kuliah</th><th>Dosen</th><th>Ruang</th><th>Tahun Akademik</th><th>Aksi</th></tr></thead><tbody><?php if(!$rows):?><tr><td colspan="9">Belum ada data jadwal.</td></tr><?php else:foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><td><?=h_jadwal($r['hari'])?></td><td><?=h_jadwal(substr($r['jam_mulai'],0,5).' - '.substr($r['jam_selesai'],0,5))?></td><td><?=h_jadwal($r['kode_mk'])?></td><td><?=h_jadwal($r['nama_mk'])?></td><td><?=h_jadwal($r['nama_dosen'])?></td><td><?=h_jadwal($r['ruang']?:'-')?></td><td><?=h_jadwal($r['tahun'].' '.$r['semester'])?></td><td><a class="btn" href="?edit=<?=$r['id_jadwal']?>">Edit</a> <form class="inline" method="post" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')"><input type="hidden" name="csrf_token" value="<?=h_jadwal($csrf)?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_jadwal" value="<?=$r['id_jadwal']?>"><button class="danger" type="submit">Hapus</button></form></td></tr><?php endforeach;endif;?></tbody></table></div></section></main></body></html>
