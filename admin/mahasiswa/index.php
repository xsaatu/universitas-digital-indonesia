<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if (empty($_SESSION['csrf_mhs'])) $_SESSION['csrf_mhs'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_mhs'];
$error = '';
$success = $_SESSION['flash_mhs'] ?? '';
unset($_SESSION['flash_mhs']);

function h_mhs($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editData = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT id_mahasiswa, nim, id_prodi, nama_mahasiswa, jenis_kelamin, tanggal_lahir, email, angkatan, status FROM mahasiswa WHERE id_mahasiswa = :id');
    $stmt->execute(['id' => $editId]);
    $editData = $stmt->fetch();
    if (!$editData) $error = 'Data mahasiswa tidak ditemukan.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($csrf, $token)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'save') {
            $id = filter_var($_POST['id_mahasiswa'] ?? '', FILTER_VALIDATE_INT);
            $idProdi = filter_var($_POST['id_prodi'] ?? '', FILTER_VALIDATE_INT);
            $nim = trim((string)($_POST['nim'] ?? ''));
            $nama = trim((string)($_POST['nama_mahasiswa'] ?? ''));
            $jk = $_POST['jenis_kelamin'] ?? '';
            $tgl = trim((string)($_POST['tanggal_lahir'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $angkatan = filter_var($_POST['angkatan'] ?? '', FILTER_VALIDATE_INT);
            $status = $_POST['status'] ?? 'Aktif';
            $allowedJk = ['', 'L', 'P'];
            $allowedStatus = ['Aktif', 'Cuti', 'Lulus', 'Nonaktif'];
            $emailValue = $email === '' ? null : $email;
            $tglValue = $tgl === '' ? null : $tgl;

            if (!$idProdi || $nim === '' || $nama === '' || !$angkatan) {
                $error = 'NIM, program studi, nama, dan angkatan wajib diisi.';
            } elseif (strlen($nim) > 25 || strlen($nama) > 120) {
                $error = 'NIM maksimal 25 karakter dan nama maksimal 120 karakter.';
            } elseif (!in_array($jk, $allowedJk, true) || !in_array($status, $allowedStatus, true)) {
                $error = 'Pilihan jenis kelamin atau status tidak valid.';
            } elseif ($angkatan < 1901 || $angkatan > 2155) {
                $error = 'Tahun angkatan tidak valid.';
            } elseif ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120)) {
                $error = 'Format email tidak valid atau terlalu panjang.';
            } elseif ($tgl !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl) || !checkdate((int)substr($tgl,5,2), (int)substr($tgl,8,2), (int)substr($tgl,0,4)))) {
                $error = 'Tanggal lahir tidak valid.';
            } else {
                $check = $pdo->prepare('SELECT COUNT(*) FROM program_studi WHERE id_prodi = :id');
                $check->execute(['id' => $idProdi]);
                if ((int)$check->fetchColumn() === 0) {
                    $error = 'Program studi yang dipilih tidak ditemukan.';
                } else {
                    try {
                        $params = ['nim'=>$nim, 'prodi'=>$idProdi, 'nama'=>$nama, 'jk'=>$jk === '' ? null : $jk,
                            'tgl'=>$tglValue, 'email'=>$emailValue, 'angkatan'=>$angkatan, 'status'=>$status];
                        if ($id) {
                            $params['id'] = $id;
                            $stmt = $pdo->prepare('UPDATE mahasiswa SET nim=:nim, id_prodi=:prodi, nama_mahasiswa=:nama, jenis_kelamin=:jk, tanggal_lahir=:tgl, email=:email, angkatan=:angkatan, status=:status WHERE id_mahasiswa=:id');
                            $stmt->execute($params);
                            $_SESSION['flash_mhs'] = 'Data mahasiswa berhasil diperbarui.';
                        } else {
                            $stmt = $pdo->prepare('INSERT INTO mahasiswa (nim,id_prodi,nama_mahasiswa,jenis_kelamin,tanggal_lahir,email,angkatan,status) VALUES (:nim,:prodi,:nama,:jk,:tgl,:email,:angkatan,:status)');
                            $stmt->execute($params);
                            $_SESSION['flash_mhs'] = 'Data mahasiswa berhasil ditambahkan.';
                        }
                        header('Location: index.php'); exit;
                    } catch (PDOException $e) {
                        $error = $e->getCode() === '23000'
                            ? 'NIM atau email sudah digunakan oleh mahasiswa lain.'
                            : 'Data gagal disimpan. Periksa kembali database.';
                    }
                }
            }
            $editData = ['id_mahasiswa'=>$id ?: '', 'nim'=>$nim, 'id_prodi'=>$idProdi ?: '',
                'nama_mahasiswa'=>$nama, 'jenis_kelamin'=>$jk, 'tanggal_lahir'=>$tgl,
                'email'=>$email, 'angkatan'=>$angkatan ?: '', 'status'=>$status];
        } elseif ($action === 'delete') {
            $id = filter_var($_POST['id_mahasiswa'] ?? '', FILTER_VALIDATE_INT);
            if (!$id) $error = 'ID mahasiswa tidak valid.';
            else {
                try {
                    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE id_mahasiswa=:id');
                    $stmt->execute(['id'=>$id]);
                    $_SESSION['flash_mhs'] = $stmt->rowCount() ? 'Data mahasiswa berhasil dihapus.' : 'Data mahasiswa tidak ditemukan.';
                    header('Location: index.php'); exit;
                } catch (PDOException $e) {
                    $error = 'Mahasiswa tidak dapat dihapus karena sudah memiliki data KRS atau nilai.';
                }
            }
        }
    }
}

$prodi = $pdo->query('SELECT p.id_prodi,p.kode_prodi,p.nama_prodi,p.jenjang,f.nama_fakultas FROM program_studi p JOIN fakultas f ON f.id_fakultas=p.id_fakultas ORDER BY p.nama_prodi')->fetchAll();
$rows = $pdo->query('SELECT m.id_mahasiswa,m.nim,m.nama_mahasiswa,m.jenis_kelamin,m.email,m.angkatan,m.status,p.nama_prodi,p.jenjang FROM mahasiswa m JOIN program_studi p ON p.id_prodi=m.id_prodi ORDER BY m.nim')->fetchAll();
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Data Mahasiswa - UDI</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}header a{color:#fff}main{max-width:1200px;margin:32px auto;padding:0 20px}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.panel{background:#fff;border-radius:12px;padding:22px;margin-top:18px;box-shadow:0 5px 18px #17324d0d}.entry{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;align-items:end}.wide{grid-column:span 2}label{display:block;font-weight:600;margin-bottom:7px}input,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;background:#fff}button,.btn{display:inline-block;border:0;border-radius:8px;padding:11px 15px;background:#145da0;color:#fff;text-decoration:none;cursor:pointer;font-size:14px}.secondary{background:#64748b}.danger{background:#b42318}.actions{display:flex;gap:7px;align-items:center}.notice{padding:12px;border-radius:8px;margin:14px 0;background:#e8f8ee;color:#176536}.error{background:#fff0f0;color:#a32121}table{width:100%;border-collapse:collapse;margin-top:12px}th,td{text-align:left;padding:12px 9px;border-bottom:1px solid #e2e8f0;white-space:nowrap}th{background:#f8fafc;color:#475569}.table-wrap{overflow-x:auto}small{color:#64748b}.inline{display:inline}
@media(max-width:850px){.entry{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:520px){.entry{grid-template-columns:1fr}.wide{grid-column:span 1}}
</style></head><body>
<header><strong>UDI | Pengelolaan Mahasiswa</strong><span>Halo, <?=h_mhs($_SESSION['admin_nama']??'Admin')?> · <a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header>
<main><div class="top"><div><h1>Data Mahasiswa</h1><small>Kelola data mahasiswa dan program studinya.</small></div><a class="btn secondary" href="../dashboard.php">← Kembali ke Dashboard</a></div>
<?php if($success):?><div class="notice"><?=h_mhs($success)?></div><?php endif;?><?php if($error):?><div class="notice error"><?=h_mhs($error)?></div><?php endif;?>
<section class="panel"><h2><?=$editData?'Edit Mahasiswa':'Tambah Mahasiswa'?></h2>
<?php if(!$prodi):?><p>Belum ada program studi. Tambahkan program studi terlebih dahulu.</p><a class="btn" href="../program_studi/index.php">Kelola Program Studi</a>
<?php else:?><form class="entry" method="post"><input type="hidden" name="csrf_token" value="<?=h_mhs($csrf)?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id_mahasiswa" value="<?=h_mhs($editData['id_mahasiswa']??'')?>">
<div><label for="nim">NIM *</label><input id="nim" name="nim" maxlength="25" required value="<?=h_mhs($editData['nim']??'')?>" placeholder="Contoh: 17250001"></div>
<div class="wide"><label for="nama">Nama Lengkap *</label><input id="nama" name="nama_mahasiswa" maxlength="120" required value="<?=h_mhs($editData['nama_mahasiswa']??'')?>" placeholder="Nama mahasiswa"></div>
<div><label for="prodi">Program Studi *</label><select id="prodi" name="id_prodi" required><option value="">Pilih program studi</option><?php foreach($prodi as $p):?><option value="<?=(int)$p['id_prodi']?>" <?=(string)($editData['id_prodi']??'')===(string)$p['id_prodi']?'selected':''?>><?=h_mhs($p['jenjang'].' - '.$p['nama_prodi'].' ('.$p['nama_fakultas'].')')?></option><?php endforeach;?></select></div>
<div><label for="jk">Jenis Kelamin</label><select id="jk" name="jenis_kelamin"><option value="">Belum dipilih</option><option value="L" <?=($editData['jenis_kelamin']??'')==='L'?'selected':''?>>Laki-laki</option><option value="P" <?=($editData['jenis_kelamin']??'')==='P'?'selected':''?>>Perempuan</option></select></div>
<div><label for="tgl">Tanggal Lahir</label><input id="tgl" type="date" name="tanggal_lahir" value="<?=h_mhs($editData['tanggal_lahir']??'')?>"></div>
<div><label for="email">Email</label><input id="email" type="email" name="email" maxlength="120" value="<?=h_mhs($editData['email']??'')?>" placeholder="nama@email.com"></div>
<div><label for="angkatan">Tahun Angkatan *</label><input id="angkatan" type="number" name="angkatan" min="1901" max="2155" required value="<?=h_mhs($editData['angkatan']??date('Y'))?>"></div>
<div><label for="status">Status</label><select id="status" name="status"><?php foreach(['Aktif','Cuti','Lulus','Nonaktif'] as $s):?><option value="<?=$s?>" <?=($editData['status']??'Aktif')===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select></div>
<div class="actions"><button type="submit"><?=$editData?'Simpan Perubahan':'Tambah Data'?></button><?php if($editData):?><a class="btn secondary" href="index.php">Batal</a><?php endif;?></div>
</form><?php endif;?></section>
<section class="panel"><h2>Daftar Mahasiswa</h2><div class="table-wrap"><table><thead><tr><th>No.</th><th>NIM</th><th>Nama</th><th>Program Studi</th><th>JK</th><th>Email</th><th>Angkatan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="9">Belum ada data mahasiswa.</td></tr><?php else:foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><td><?=h_mhs($r['nim'])?></td><td><?=h_mhs($r['nama_mahasiswa'])?></td><td><?=h_mhs($r['jenjang'].' '.$r['nama_prodi'])?></td><td><?=h_mhs($r['jenis_kelamin']??'-')?></td><td><?=h_mhs($r['email']??'-')?></td><td><?=h_mhs($r['angkatan'])?></td><td><?=h_mhs($r['status'])?></td><td><div class="actions"><a class="btn" href="?edit=<?=(int)$r['id_mahasiswa']?>">Edit</a><form class="inline" method="post" onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')"><input type="hidden" name="csrf_token" value="<?=h_mhs($csrf)?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_mahasiswa" value="<?=(int)$r['id_mahasiswa']?>"><button class="danger" type="submit">Hapus</button></form></div></td></tr><?php endforeach;endif;?>
</tbody></table></div></section></main></body></html>
