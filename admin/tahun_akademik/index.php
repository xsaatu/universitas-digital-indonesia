<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if (empty($_SESSION['csrf_tahun'])) $_SESSION['csrf_tahun'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_tahun'];
$error = '';
$success = $_SESSION['flash_tahun'] ?? '';
unset($_SESSION['flash_tahun']);
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editData = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT id_tahun_akademik, tahun, semester, tanggal_mulai, tanggal_selesai, status FROM tahun_akademik WHERE id_tahun_akademik = :id');
    $stmt->execute(['id' => $editId]);
    $editData = $stmt->fetch();
    if (!$editData) $error = 'Data tahun akademik tidak ditemukan.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrf, $postedToken)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'save') {
            $id = filter_var($_POST['id_tahun_akademik'] ?? '', FILTER_VALIDATE_INT);
            $tahun = trim((string)($_POST['tahun'] ?? ''));
            $semester = (string)($_POST['semester'] ?? '');
            $mulai = trim((string)($_POST['tanggal_mulai'] ?? ''));
            $selesai = trim((string)($_POST['tanggal_selesai'] ?? ''));
            $status = (string)($_POST['status'] ?? 'Tidak Aktif');
            $validDate = static function(string $value): bool { if ($value === '') return true; $d = DateTime::createFromFormat('!Y-m-d', $value); return $d && $d->format('Y-m-d') === $value; };
            if (!preg_match('/^\d{4}\/\d{4}$/', $tahun)) {
                $error = 'Format tahun harus seperti 2026/2027.';
            } elseif (!in_array($semester, ['Ganjil','Genap','Pendek'], true) || !in_array($status, ['Aktif','Tidak Aktif'], true)) {
                $error = 'Semester atau status tidak valid.';
            } elseif (!$validDate($mulai) || !$validDate($selesai)) {
                $error = 'Format tanggal tidak valid.';
            } elseif ($mulai !== '' && $selesai !== '' && $mulai > $selesai) {
                $error = 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.';
            } else {
                try {
                    $pdo->beginTransaction();
                    if ($status === 'Aktif') {
                        $deactivate = $pdo->prepare("UPDATE tahun_akademik SET status = 'Tidak Aktif' WHERE status = 'Aktif' AND id_tahun_akademik <> :id");
                        $deactivate->execute(['id' => $id ?: 0]);
                    }
                    $params = ['tahun'=>$tahun, 'semester'=>$semester, 'mulai'=>$mulai !== '' ? $mulai : null, 'selesai'=>$selesai !== '' ? $selesai : null, 'status'=>$status];
                    if ($id) {
                        $params['id'] = $id;
                        $stmt = $pdo->prepare('UPDATE tahun_akademik SET tahun=:tahun, semester=:semester, tanggal_mulai=:mulai, tanggal_selesai=:selesai, status=:status WHERE id_tahun_akademik=:id');
                        $stmt->execute($params);
                        $_SESSION['flash_tahun'] = 'Data tahun akademik berhasil diperbarui.';
                    } else {
                        $stmt = $pdo->prepare('INSERT INTO tahun_akademik (tahun, semester, tanggal_mulai, tanggal_selesai, status) VALUES (:tahun,:semester,:mulai,:selesai,:status)');
                        $stmt->execute($params);
                        $_SESSION['flash_tahun'] = 'Tahun akademik berhasil ditambahkan.';
                    }
                    $pdo->commit();
                    header('Location: index.php'); exit;
                } catch (PDOException $e) {
                    if ($pdo->inTransaction()) $pdo->rollBack();
                    $error = $e->getCode() === '23000' ? 'Kombinasi tahun dan semester tersebut sudah terdaftar.' : 'Data gagal disimpan. Periksa kembali database.';
                }
            }
            $editData = ['id_tahun_akademik'=>$id ?: '', 'tahun'=>$tahun, 'semester'=>$semester, 'tanggal_mulai'=>$mulai, 'tanggal_selesai'=>$selesai, 'status'=>$status];
        } elseif ($action === 'delete') {
            $id = filter_var($_POST['id_tahun_akademik'] ?? '', FILTER_VALIDATE_INT);
            if (!$id) $error = 'ID tahun akademik tidak valid.';
            else {
                try {
                    $stmt = $pdo->prepare('DELETE FROM tahun_akademik WHERE id_tahun_akademik=:id');
                    $stmt->execute(['id'=>$id]);
                    $_SESSION['flash_tahun'] = $stmt->rowCount() ? 'Data tahun akademik berhasil dihapus.' : 'Data tidak ditemukan.';
                    header('Location: index.php'); exit;
                } catch (PDOException $e) { $error = 'Tahun akademik tidak dapat dihapus karena sudah digunakan oleh jadwal kuliah atau KRS.'; }
            }
        }
    }
}
$rows = $pdo->query('SELECT t.id_tahun_akademik,t.tahun,t.semester,t.tanggal_mulai,t.tanggal_selesai,t.status, COUNT(DISTINCT j.id_jadwal) AS jumlah_jadwal, COUNT(DISTINCT k.id_krs) AS jumlah_krs FROM tahun_akademik t LEFT JOIN jadwal_kuliah j ON j.id_tahun_akademik=t.id_tahun_akademik LEFT JOIN krs k ON k.id_tahun_akademik=t.id_tahun_akademik GROUP BY t.id_tahun_akademik,t.tahun,t.semester,t.tanggal_mulai,t.tanggal_selesai,t.status ORDER BY t.tahun DESC, t.semester ASC');
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tahun Akademik - UDI</title><style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}header a{color:#fff}main{max-width:1150px;margin:32px auto;padding:0 20px}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.panel{background:#fff;border-radius:12px;padding:22px;margin-top:18px;box-shadow:0 5px 18px #17324d0d}.entry{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;align-items:end}label{display:block;font-weight:600;margin-bottom:7px}input,select{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px}button,.btn{display:inline-block;border:0;border-radius:8px;padding:11px 15px;background:#145da0;color:white;text-decoration:none;cursor:pointer;font-size:14px}.secondary{background:#64748b}.danger{background:#b42318}.actions{display:flex;gap:7px;align-items:center;flex-wrap:wrap}.inline{display:inline}.notice{padding:12px;border-radius:8px;margin:14px 0;background:#e8f8ee;color:#176536}.error{background:#fff0f0;color:#a32121}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;margin-top:12px;min-width:850px}th,td{text-align:left;padding:12px 10px;border-bottom:1px solid #e2e8f0}th{color:#475569;background:#f8fafc}small{color:#64748b}.status{font-weight:bold;color:#176536}.inactive{color:#64748b}@media(max-width:750px){.entry{grid-template-columns:1fr}}
</style></head><body>
<header><strong>UDI | Pengelolaan Tahun Akademik</strong><span>Halo, <?= h($_SESSION['admin_nama'] ?? 'Admin') ?> · <a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header>
<main><div class="top"><div><h1>Data Tahun Akademik</h1><small>Kelola periode akademik dan status periode aktif.</small></div><a class="btn secondary" href="../dashboard.php">← Kembali ke Dashboard</a></div>
<?php if ($success): ?><div class="notice"><?= h($success) ?></div><?php endif; ?><?php if ($error): ?><div class="notice error"><?= h($error) ?></div><?php endif; ?>
<section class="panel"><h2><?= $editData ? 'Edit Tahun Akademik' : 'Tambah Tahun Akademik' ?></h2><form class="entry" method="post">
<input type="hidden" name="csrf_token" value="<?= h($csrf) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id_tahun_akademik" value="<?= h($editData['id_tahun_akademik'] ?? '') ?>">
<div><label for="tahun">Tahun Akademik</label><input id="tahun" name="tahun" maxlength="9" pattern="[0-9]{4}/[0-9]{4}" placeholder="2026/2027" required value="<?= h($editData['tahun'] ?? '') ?>"></div>
<div><label for="semester">Semester</label><select id="semester" name="semester" required><?php foreach (['Ganjil','Genap','Pendek'] as $v): ?><option value="<?= h($v) ?>" <?= ($editData['semester'] ?? '') === $v ? 'selected' : '' ?>><?= h($v) ?></option><?php endforeach; ?></select></div>
<div><label for="status">Status</label><select id="status" name="status" required><?php foreach (['Tidak Aktif','Aktif'] as $v): ?><option value="<?= h($v) ?>" <?= ($editData['status'] ?? 'Tidak Aktif') === $v ? 'selected' : '' ?>><?= h($v) ?></option><?php endforeach; ?></select></div>
<div><label for="mulai">Tanggal Mulai</label><input id="mulai" type="date" name="tanggal_mulai" value="<?= h($editData['tanggal_mulai'] ?? '') ?>"></div>
<div><label for="selesai">Tanggal Selesai</label><input id="selesai" type="date" name="tanggal_selesai" value="<?= h($editData['tanggal_selesai'] ?? '') ?>"></div>
<div class="actions"><button type="submit"><?= $editData ? 'Simpan Perubahan' : 'Tambah Data' ?></button><?php if ($editData): ?><a class="btn secondary" href="index.php">Batal</a><?php endif; ?></div>
</form><p><small>Catatan: jika satu periode diatur menjadi Aktif, periode aktif lainnya otomatis menjadi Tidak Aktif.</small></p></section>
<section class="panel"><h2>Daftar Tahun Akademik</h2><div class="table-wrap"><table><thead><tr><th>No.</th><th>Tahun</th><th>Semester</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Status</th><th>Jadwal</th><th>KRS</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="9">Belum ada data tahun akademik. Tambahkan melalui formulir di atas.</td></tr><?php else: foreach ($rows as $i=>$row): ?><tr><td><?= $i+1 ?></td><td><?= h($row['tahun']) ?></td><td><?= h($row['semester']) ?></td><td><?= h($row['tanggal_mulai'] ?: '-') ?></td><td><?= h($row['tanggal_selesai'] ?: '-') ?></td><td class="<?= $row['status']==='Aktif'?'status':'inactive' ?>"><?= h($row['status']) ?></td><td><?= (int)$row['jumlah_jadwal'] ?></td><td><?= (int)$row['jumlah_krs'] ?></td><td><div class="actions"><a class="btn" href="?edit=<?= (int)$row['id_tahun_akademik'] ?>">Edit</a><form class="inline" method="post" onsubmit="return confirm('Yakin ingin menghapus periode ini?')"><input type="hidden" name="csrf_token" value="<?= h($csrf) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_tahun_akademik" value="<?= (int)$row['id_tahun_akademik'] ?>"><button class="danger" type="submit">Hapus</button></form></div></td></tr><?php endforeach; endif; ?>
</tbody></table></div></section></main></body></html>
