<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if (empty($_SESSION['csrf_dosen'])) $_SESSION['csrf_dosen'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_dosen'];
$error = '';
$success = $_SESSION['flash_dosen'] ?? '';
unset($_SESSION['flash_dosen']);
function h_dosen($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editData = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT id_dosen,nidn,nama_dosen,email,no_telepon FROM dosen WHERE id_dosen=:id');
    $stmt->execute(['id'=>$editId]);
    $editData = $stmt->fetch();
    if (!$editData) $error = 'Data dosen tidak ditemukan.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($csrf, $token)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'save') {
            $id = filter_var($_POST['id_dosen'] ?? '', FILTER_VALIDATE_INT);
            $nidn = trim((string)($_POST['nidn'] ?? ''));
            $nama = trim((string)($_POST['nama_dosen'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $telepon = trim((string)($_POST['no_telepon'] ?? ''));
            if ($nidn === '' || $nama === '') {
                $error = 'NIDN dan nama dosen wajib diisi.';
            } elseif (strlen($nidn)>20 || strlen($nama)>120 || strlen($email)>120 || strlen($telepon)>25) {
                $error = 'Ada isian yang melebihi batas karakter.';
            } elseif ($email !== '' && !filter_var($email,FILTER_VALIDATE_EMAIL)) {
                $error = 'Format email tidak valid.';
            } else {
                try {
                    $params=['nidn'=>$nidn,'nama'=>$nama,'email'=>$email===''?null:$email,'telepon'=>$telepon===''?null:$telepon];
                    if ($id) {
                        $params['id']=$id;
                        $stmt=$pdo->prepare('UPDATE dosen SET nidn=:nidn,nama_dosen=:nama,email=:email,no_telepon=:telepon WHERE id_dosen=:id');
                        $stmt->execute($params);
                        $_SESSION['flash_dosen']='Data dosen berhasil diperbarui.';
                    } else {
                        $stmt=$pdo->prepare('INSERT INTO dosen (nidn,nama_dosen,email,no_telepon) VALUES (:nidn,:nama,:email,:telepon)');
                        $stmt->execute($params);
                        $_SESSION['flash_dosen']='Data dosen berhasil ditambahkan.';
                    }
                    header('Location: index.php'); exit;
                } catch (PDOException $e) {
                    $error = $e->getCode()==='23000' ? 'NIDN atau email sudah digunakan.' : 'Data gagal disimpan. Periksa kembali database.';
                }
            }
            $editData=['id_dosen'=>$id?:'','nidn'=>$nidn,'nama_dosen'=>$nama,'email'=>$email,'no_telepon'=>$telepon];
        } elseif ($action==='delete') {
            $id=filter_var($_POST['id_dosen']??'',FILTER_VALIDATE_INT);
            if (!$id) $error='ID dosen tidak valid.';
            else {
                try {
                    $stmt=$pdo->prepare('DELETE FROM dosen WHERE id_dosen=:id');
                    $stmt->execute(['id'=>$id]);
                    $_SESSION['flash_dosen']=$stmt->rowCount()?'Data dosen berhasil dihapus.':'Data dosen tidak ditemukan.';
                    header('Location: index.php'); exit;
                } catch (PDOException $e) {
                    $error='Dosen tidak dapat dihapus karena masih digunakan pada jadwal kuliah.';
                }
            }
        }
    }
}
$rows=$pdo->query('SELECT id_dosen,nidn,nama_dosen,email,no_telepon FROM dosen ORDER BY nama_dosen')->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Data Dosen - UDI</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}header a{color:#fff}main{max-width:1100px;margin:32px auto;padding:0 20px}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.panel{background:#fff;border-radius:12px;padding:22px;margin-top:18px;box-shadow:0 5px 18px #17324d0d}.entry{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;align-items:end}label{display:block;font-weight:600;margin-bottom:7px}input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px}button,.btn{display:inline-block;border:0;border-radius:8px;padding:11px 15px;background:#145da0;color:#fff;text-decoration:none;cursor:pointer;font-size:14px}.secondary{background:#64748b}.danger{background:#b42318}.actions{display:flex;gap:7px;align-items:center}.notice{padding:12px;border-radius:8px;margin:14px 0;background:#e8f8ee;color:#176536}.error{background:#fff0f0;color:#a32121}table{width:100%;border-collapse:collapse;margin-top:12px}th,td{text-align:left;padding:12px 10px;border-bottom:1px solid #e2e8f0}th{background:#f8fafc;color:#475569}.table-wrap{overflow-x:auto}small{color:#64748b}.inline{display:inline}@media(max-width:800px){.entry{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:520px){.entry{grid-template-columns:1fr}}
</style></head><body>
<header><strong>UDI | Pengelolaan Dosen</strong><span>Halo, <?=h_dosen($_SESSION['admin_nama']??'Admin')?> · <a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header>
<main><div class="top"><div><h1>Data Dosen</h1><small>Kelola identitas dan informasi kontak dosen.</small></div><a class="btn secondary" href="../dashboard.php">← Kembali ke Dashboard</a></div>
<?php if($success):?><div class="notice"><?=h_dosen($success)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=h_dosen($error)?></div><?php endif;?>
<section class="panel"><h2><?=$editData?'Edit Data Dosen':'Tambah Dosen'?></h2>
<form class="entry" method="post"><input type="hidden" name="csrf_token" value="<?=h_dosen($csrf)?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id_dosen" value="<?=h_dosen($editData['id_dosen']??'')?>">
<div><label for="nidn">NIDN *</label><input id="nidn" name="nidn" maxlength="20" required value="<?=h_dosen($editData['nidn']??'')?>" placeholder="Nomor induk dosen"></div>
<div><label for="nama">Nama Dosen *</label><input id="nama" name="nama_dosen" maxlength="120" required value="<?=h_dosen($editData['nama_dosen']??'')?>" placeholder="Nama lengkap"></div>
<div><label for="email">Email</label><input id="email" type="email" name="email" maxlength="120" value="<?=h_dosen($editData['email']??'')?>" placeholder="nama@email.com"></div>
<div><label for="telepon">No. Telepon</label><input id="telepon" name="no_telepon" maxlength="25" value="<?=h_dosen($editData['no_telepon']??'')?>" placeholder="08xxxxxxxxxx"></div>
<div class="actions"><button type="submit"><?=$editData?'Simpan Perubahan':'Tambah Data'?></button><?php if($editData):?><a class="btn secondary" href="index.php">Batal</a><?php endif;?></div>
</form></section>
<section class="panel"><h2>Daftar Dosen</h2><div class="table-wrap"><table><thead><tr><th>No.</th><th>NIDN</th><th>Nama Dosen</th><th>Email</th><th>No. Telepon</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="6">Belum ada data dosen.</td></tr><?php else:foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><td><?=h_dosen($r['nidn'])?></td><td><?=h_dosen($r['nama_dosen'])?></td><td><?=h_dosen($r['email']??'-')?></td><td><?=h_dosen($r['no_telepon']??'-')?></td><td><div class="actions"><a class="btn" href="?edit=<?=(int)$r['id_dosen']?>">Edit</a><form class="inline" method="post" onsubmit="return confirm('Yakin ingin menghapus data dosen ini?')"><input type="hidden" name="csrf_token" value="<?=h_dosen($csrf)?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_dosen" value="<?=(int)$r['id_dosen']?>"><button class="danger" type="submit">Hapus</button></form></div></td></tr><?php endforeach;endif;?>
</tbody></table></div></section></main></body></html>
