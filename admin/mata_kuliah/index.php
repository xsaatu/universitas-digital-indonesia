<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if (empty($_SESSION['csrf_mk'])) $_SESSION['csrf_mk'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_mk'];
$error = '';
$success = $_SESSION['flash_mk'] ?? '';
unset($_SESSION['flash_mk']);
function h_mk($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editData = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT id_mk,id_prodi,kode_mk,nama_mk,sks,semester FROM mata_kuliah WHERE id_mk=:id');
    $stmt->execute(['id'=>$editId]);
    $editData = $stmt->fetch();
    if (!$editData) $error = 'Data mata kuliah tidak ditemukan.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($csrf, $token)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'save') {
            $id = filter_var($_POST['id_mk'] ?? '', FILTER_VALIDATE_INT);
            $idProdi = filter_var($_POST['id_prodi'] ?? '', FILTER_VALIDATE_INT);
            $kode = strtoupper(trim((string)($_POST['kode_mk'] ?? '')));
            $nama = trim((string)($_POST['nama_mk'] ?? ''));
            $sks = filter_var($_POST['sks'] ?? '', FILTER_VALIDATE_INT);
            $semester = filter_var($_POST['semester'] ?? '', FILTER_VALIDATE_INT);

            if (!$idProdi || $kode === '' || $nama === '' || $sks === false || $semester === false) {
                $error = 'Program studi, kode, nama mata kuliah, SKS, dan semester wajib diisi.';
            } elseif (strlen($kode) > 20 || strlen($nama) > 120) {
                $error = 'Kode maksimal 20 karakter dan nama maksimal 120 karakter.';
            } elseif ($sks < 1 || $sks > 6) {
                $error = 'Jumlah SKS harus antara 1 sampai 6.';
            } elseif ($semester < 1 || $semester > 14) {
                $error = 'Semester harus antara 1 sampai 14.';
            } else {
                $check = $pdo->prepare('SELECT COUNT(*) FROM program_studi WHERE id_prodi=:id');
                $check->execute(['id'=>$idProdi]);
                if ((int)$check->fetchColumn() === 0) {
                    $error = 'Program studi yang dipilih tidak ditemukan.';
                } else {
                    try {
                        $params = ['prodi'=>$idProdi,'kode'=>$kode,'nama'=>$nama,'sks'=>$sks,'semester'=>$semester];
                        if ($id) {
                            $params['id'] = $id;
                            $stmt = $pdo->prepare('UPDATE mata_kuliah SET id_prodi=:prodi,kode_mk=:kode,nama_mk=:nama,sks=:sks,semester=:semester WHERE id_mk=:id');
                            $stmt->execute($params);
                            $_SESSION['flash_mk'] = 'Data mata kuliah berhasil diperbarui.';
                        } else {
                            $stmt = $pdo->prepare('INSERT INTO mata_kuliah (id_prodi,kode_mk,nama_mk,sks,semester) VALUES (:prodi,:kode,:nama,:sks,:semester)');
                            $stmt->execute($params);
                            $_SESSION['flash_mk'] = 'Mata kuliah berhasil ditambahkan.';
                        }
                        header('Location: index.php'); exit;
                    } catch (PDOException $e) {
                        $error = $e->getCode() === '23000' ? 'Kode mata kuliah sudah digunakan.' : 'Data gagal disimpan. Periksa kembali database.';
                    }
                }
            }
            $editData = ['id_mk'=>$id?:'','id_prodi'=>$idProdi?:'','kode_mk'=>$kode,'nama_mk'=>$nama,'sks'=>$sks?:'','semester'=>$semester?:''];
        } elseif ($action === 'delete') {
            $id = filter_var($_POST['id_mk'] ?? '', FILTER_VALIDATE_INT);
            if (!$id) $error = 'ID mata kuliah tidak valid.';
            else {
                try {
                    $stmt = $pdo->prepare('DELETE FROM mata_kuliah WHERE id_mk=:id');
                    $stmt->execute(['id'=>$id]);
                    $_SESSION['flash_mk'] = $stmt->rowCount() ? 'Mata kuliah berhasil dihapus.' : 'Data mata kuliah tidak ditemukan.';
                    header('Location: index.php'); exit;
                } catch (PDOException $e) {
                    $error = 'Mata kuliah tidak dapat dihapus karena sudah digunakan pada jadwal atau KRS.';
                }
            }
        }
    }
}

$prodi = $pdo->query('SELECT p.id_prodi,p.kode_prodi,p.nama_prodi,p.jenjang,f.nama_fakultas FROM program_studi p JOIN fakultas f ON f.id_fakultas=p.id_fakultas ORDER BY p.nama_prodi')->fetchAll();
$rows = $pdo->query('SELECT m.id_mk,m.kode_mk,m.nama_mk,m.sks,m.semester,p.nama_prodi,p.jenjang FROM mata_kuliah m JOIN program_studi p ON p.id_prodi=m.id_prodi ORDER BY p.nama_prodi,m.semester,m.kode_mk')->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Data Mata Kuliah - UDI</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}header a{color:#fff}main{max-width:1150px;margin:32px auto;padding:0 20px}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.panel{background:#fff;border-radius:12px;padding:22px;margin-top:18px;box-shadow:0 5px 18px #17324d0d}.entry{display:grid;grid-template-columns:2fr 1fr 2fr 1fr 1fr auto;gap:12px;align-items:end}label{display:block;font-weight:600;margin-bottom:7px}input,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;background:#fff}button,.btn{display:inline-block;border:0;border-radius:8px;padding:11px 15px;background:#145da0;color:#fff;text-decoration:none;cursor:pointer;font-size:14px}.secondary{background:#64748b}.danger{background:#b42318}.actions{display:flex;gap:7px;align-items:center}.notice{padding:12px;border-radius:8px;margin:14px 0;background:#e8f8ee;color:#176536}.error{background:#fff0f0;color:#a32121}table{width:100%;border-collapse:collapse;margin-top:12px}th,td{text-align:left;padding:12px 10px;border-bottom:1px solid #e2e8f0;white-space:nowrap}th{background:#f8fafc;color:#475569}.table-wrap{overflow-x:auto}small{color:#64748b}.inline{display:inline}
@media(max-width:950px){.entry{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:600px){.entry{grid-template-columns:1fr}}
</style></head><body>
<header><strong>UDI | Pengelolaan Mata Kuliah</strong><span>Halo, <?=h_mk($_SESSION['admin_nama']??'Admin')?> · <a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header>
<main><div class="top"><div><h1>Data Mata Kuliah</h1><small>Kelola mata kuliah berdasarkan program studi.</small></div><a class="btn secondary" href="../dashboard.php">← Kembali ke Dashboard</a></div>
<?php if($success):?><div class="notice"><?=h_mk($success)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=h_mk($error)?></div><?php endif;?>
<section class="panel"><h2><?=$editData?'Edit Mata Kuliah':'Tambah Mata Kuliah'?></h2>
<?php if(!$prodi):?><p>Belum ada program studi. Tambahkan program studi terlebih dahulu.</p><a class="btn" href="../program_studi/index.php">Kelola Program Studi</a>
<?php else:?><form class="entry" method="post"><input type="hidden" name="csrf_token" value="<?=h_mk($csrf)?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id_mk" value="<?=h_mk($editData['id_mk']??'')?>">
<div><label for="prodi">Program Studi *</label><select id="prodi" name="id_prodi" required><option value="">Pilih prodi</option><?php foreach($prodi as $p):?><option value="<?=(int)$p['id_prodi']?>" <?=(string)($editData['id_prodi']??'')===(string)$p['id_prodi']?'selected':''?>><?=h_mk($p['jenjang'].' '.$p['nama_prodi'].' - '.$p['nama_fakultas'])?></option><?php endforeach;?></select></div>
<div><label for="kode">Kode MK *</label><input id="kode" name="kode_mk" maxlength="20" required value="<?=h_mk($editData['kode_mk']??'')?>" placeholder="TI101"></div>
<div><label for="nama">Nama Mata Kuliah *</label><input id="nama" name="nama_mk" maxlength="120" required value="<?=h_mk($editData['nama_mk']??'')?>" placeholder="Pengantar Teknologi Informasi"></div>
<div><label for="sks">SKS *</label><select id="sks" name="sks" required><?php for($i=1;$i<=6;$i++):?><option value="<?=$i?>" <?=(string)($editData['sks']??'3')===(string)$i?'selected':''?>><?=$i?> SKS</option><?php endfor;?></select></div>
<div><label for="semester">Semester *</label><select id="semester" name="semester" required><?php for($i=1;$i<=14;$i++):?><option value="<?=$i?>" <?=(string)($editData['semester']??'1')===(string)$i?'selected':''?>>Semester <?=$i?></option><?php endfor;?></select></div>
<div class="actions"><button type="submit"><?=$editData?'Simpan Perubahan':'Tambah Data'?></button><?php if($editData):?><a class="btn secondary" href="index.php">Batal</a><?php endif;?></div>
</form><?php endif;?></section>
<section class="panel"><h2>Daftar Mata Kuliah</h2><div class="table-wrap"><table><thead><tr><th>No.</th><th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Program Studi</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="7">Belum ada data mata kuliah.</td></tr><?php else:foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><td><?=h_mk($r['kode_mk'])?></td><td><?=h_mk($r['nama_mk'])?></td><td><?=h_mk($r['sks'])?></td><td><?=h_mk($r['semester'])?></td><td><?=h_mk($r['jenjang'].' '.$r['nama_prodi'])?></td><td><div class="actions"><a class="btn" href="?edit=<?=(int)$r['id_mk']?>">Edit</a><form class="inline" method="post" onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')"><input type="hidden" name="csrf_token" value="<?=h_mk($csrf)?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_mk" value="<?=(int)$r['id_mk']?>"><button class="danger" type="submit">Hapus</button></form></div></td></tr><?php endforeach;endif;?>
</tbody></table></div></section></main></body></html>
