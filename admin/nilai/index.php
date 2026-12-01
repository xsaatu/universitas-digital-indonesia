<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
if (empty($_SESSION['csrf_nilai'])) $_SESSION['csrf_nilai'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_nilai'];
$error = '';
$success = $_SESSION['flash_nilai'] ?? '';
unset($_SESSION['flash_nilai']);
function h_nilai($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$filter = filter_input(INPUT_GET, 'krs', FILTER_VALIDATE_INT) ?: 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($csrf, $token)) {
        $error = 'Permintaan tidak valid. Muat ulang halaman.';
    } else {
        $detailId = filter_var($_POST['id_krs_detail'] ?? '', FILTER_VALIDATE_INT);
        $angkaRaw = trim((string)($_POST['nilai_angka'] ?? ''));
        $huruf = (string)($_POST['nilai_huruf'] ?? '');
        $allowed = ['A','A-','B+','B','B-','C+','C','D','E'];
        $angka = $angkaRaw === '' ? null : filter_var(str_replace(',', '.', $angkaRaw), FILTER_VALIDATE_FLOAT);
        if (!$detailId || ($angkaRaw !== '' && ($angka === false || $angka < 0 || $angka > 100)) || !in_array($huruf, $allowed, true)) {
            $error = 'Pilih peserta/mata kuliah dan masukkan nilai angka 0–100 serta nilai huruf yang valid.';
        } else {
            $check = $pdo->prepare('SELECT k.id_krs FROM krs_detail kd JOIN krs k ON k.id_krs=kd.id_krs WHERE kd.id_krs_detail=:id');
            $check->execute(['id'=>$detailId]);
            $owner = $check->fetchColumn();
            if (!$owner) {
                $error = 'Data KRS detail tidak ditemukan.';
            } else {
                $st = $pdo->prepare('INSERT INTO nilai(id_krs_detail,nilai_angka,nilai_huruf) VALUES(:detail,:angka,:huruf) ON DUPLICATE KEY UPDATE nilai_angka=VALUES(nilai_angka), nilai_huruf=VALUES(nilai_huruf)');
                $st->execute(['detail'=>$detailId, 'angka'=>$angka, 'huruf'=>$huruf]);
                $_SESSION['flash_nilai'] = 'Nilai mahasiswa berhasil disimpan.';
                header('Location: index.php?krs='.(int)$owner); exit;
            }
        }
        $filter = filter_var($_POST['filter_krs'] ?? '', FILTER_VALIDATE_INT) ?: $filter;
    }
}
$krsList = $pdo->query("SELECT k.id_krs,m.nim,m.nama_mahasiswa,t.tahun,t.semester FROM krs k JOIN mahasiswa m ON m.id_mahasiswa=k.id_mahasiswa JOIN tahun_akademik t ON t.id_tahun_akademik=k.id_tahun_akademik ORDER BY t.tahun DESC,k.id_krs DESC")->fetchAll();
$sql = "SELECT kd.id_krs_detail,k.id_krs,m.nim,m.nama_mahasiswa,t.tahun,t.semester,mk.kode_mk,mk.nama_mk,mk.sks,d.nama_dosen,n.nilai_angka,n.nilai_huruf FROM krs_detail kd JOIN krs k ON k.id_krs=kd.id_krs JOIN mahasiswa m ON m.id_mahasiswa=k.id_mahasiswa JOIN tahun_akademik t ON t.id_tahun_akademik=k.id_tahun_akademik JOIN jadwal_kuliah j ON j.id_jadwal=kd.id_jadwal JOIN mata_kuliah mk ON mk.id_mk=j.id_mk JOIN dosen d ON d.id_dosen=j.id_dosen LEFT JOIN nilai n ON n.id_krs_detail=kd.id_krs_detail";
$params=[];
if ($filter) { $sql .= ' WHERE k.id_krs=:krs'; $params['krs']=$filter; }
$sql .= ' ORDER BY m.nama_mahasiswa,t.tahun DESC,FIELD(t.semester,"Ganjil","Genap","Pendek"),mk.nama_mk';
$st=$pdo->prepare($sql); $st->execute($params); $rows=$st->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Kelola Nilai - UDI</title><style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}header a{color:#fff}main{max-width:1250px;margin:30px auto;padding:0 18px}.panel{background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 16px #17324d0d;margin:18px 0}.msg{padding:12px;border-radius:7px;background:#dcfce7;color:#166534}.err{padding:12px;border-radius:7px;background:#fee2e2;color:#991b1b}.muted{color:#64748b}.filter{display:flex;gap:10px;align-items:end;flex-wrap:wrap}.filter select{min-width:280px}label{display:block;font-weight:bold;margin:8px 0 5px}input,select{padding:9px;border:1px solid #cbd5e1;border-radius:7px}button,.btn{border:0;background:#145da0;color:#fff;padding:9px 12px;border-radius:7px;cursor:pointer;text-decoration:none;display:inline-block}.tablewrap{overflow:auto}table{border-collapse:collapse;width:100%;min-width:900px}th,td{text-align:left;padding:11px;border-bottom:1px solid #e2e8f0;vertical-align:middle}th{background:#f8fafc}form.inline{display:flex;gap:6px;align-items:center;flex-wrap:wrap}.grade{width:90px}.letter{width:85px}.pill{padding:4px 8px;border-radius:20px;background:#e0f2fe;color:#075985;font-size:12px}
</style></head><body><header><strong>UDI | Kelola Nilai</strong><span><a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header><main><h1>Nilai Mahasiswa</h1><p class="muted">Masukkan dan perbarui nilai untuk mata kuliah yang tercantum pada KRS mahasiswa.</p>
<?php if($success): ?><p class="msg"><?=h_nilai($success)?></p><?php endif; ?><?php if($error): ?><p class="err"><?=h_nilai($error)?></p><?php endif; ?>
<section class="panel"><form method="get" class="filter"><div><label for="krs">Filter KRS / Mahasiswa</label><select name="krs" id="krs"><option value="">Semua KRS</option><?php foreach($krsList as $k): ?><option value="<?=$k['id_krs']?>" <?=$filter===(int)$k['id_krs']?'selected':''?>><?=h_nilai($k['nim'].' - '.$k['nama_mahasiswa'].' | '.$k['tahun'].' '.$k['semester'])?></option><?php endforeach; ?></select></div><button type="submit">Tampilkan</button><a class="btn" href="index.php">Reset</a></form></section>
<section class="panel"><h2>Daftar Nilai</h2><div class="tablewrap"><table><thead><tr><th>Mahasiswa</th><th>Periode</th><th>Mata Kuliah</th><th>SKS</th><th>Dosen</th><th>Nilai Angka</th><th>Nilai Huruf</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?=h_nilai($r['nim'].' - '.$r['nama_mahasiswa'])?></td><td><?=h_nilai($r['tahun'].' / '.$r['semester'])?></td><td><?=h_nilai($r['kode_mk'].' - '.$r['nama_mk'])?></td><td><?=$r['sks']?></td><td><?=h_nilai($r['nama_dosen'])?></td><td colspan="3"><form method="post" class="inline"><input type="hidden" name="csrf_token" value="<?=h_nilai($csrf)?>"><input type="hidden" name="id_krs_detail" value="<?=$r['id_krs_detail']?>"><input type="hidden" name="filter_krs" value="<?=$filter?>"><input class="grade" type="number" name="nilai_angka" min="0" max="100" step="0.01" placeholder="0–100" value="<?=h_nilai($r['nilai_angka'] ?? '')?>" aria-label="Nilai angka"><select class="letter" name="nilai_huruf" aria-label="Nilai huruf" required><?php foreach(['A','A-','B+','B','B-','C+','C','D','E'] as $g): ?><option value="<?=$g?>" <?=($r['nilai_huruf']??'')===$g?'selected':''?>><?=$g?></option><?php endforeach; ?></select><button type="submit">Simpan</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="8">Belum ada mata kuliah pada KRS. Buat KRS dan tambahkan jadwal terlebih dahulu.</td></tr><?php endif; ?></tbody></table></div><p class="muted"><small>Nilai angka boleh dikosongkan jika belum tersedia. Nilai huruf dipilih secara manual sesuai ketentuan kampus.</small></p></section></main></body></html>
