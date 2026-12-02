<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if (empty($_SESSION['csrf_prodi'])) {
    $_SESSION['csrf_prodi'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_prodi'];
$error = '';
$success = $_SESSION['flash_prodi'] ?? '';
unset($_SESSION['flash_prodi']);

function h_prodi($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editData = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT id_prodi, id_fakultas, kode_prodi, nama_prodi, jenjang FROM program_studi WHERE id_prodi = :id');
    $stmt->execute(['id' => $editId]);
    $editData = $stmt->fetch();
    if (!$editData) {
        $error = 'Data program studi tidak ditemukan.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrf, $postedToken)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'save') {
            $id = filter_var($_POST['id_prodi'] ?? '', FILTER_VALIDATE_INT);
            $idFakultas = filter_var($_POST['id_fakultas'] ?? '', FILTER_VALIDATE_INT);
            $kode = strtoupper(trim((string)($_POST['kode_prodi'] ?? '')));
            $nama = trim((string)($_POST['nama_prodi'] ?? ''));
            $jenjang = $_POST['jenjang'] ?? 'S1';
            $allowedJenjang = ['D3', 'D4', 'S1', 'S2', 'S3'];

            if (!$idFakultas || $kode === '' || $nama === '') {
                $error = 'Fakultas, kode prodi, dan nama prodi wajib diisi.';
            } elseif (strlen($kode) > 15 || strlen($nama) > 120) {
                $error = 'Kode maksimal 15 karakter dan nama maksimal 120 karakter.';
            } elseif (!in_array($jenjang, $allowedJenjang, true)) {
                $error = 'Jenjang pendidikan tidak valid.';
            } else {
                $check = $pdo->prepare('SELECT COUNT(*) FROM fakultas WHERE id_fakultas = :id');
                $check->execute(['id' => $idFakultas]);
                if ((int)$check->fetchColumn() === 0) {
                    $error = 'Fakultas yang dipilih tidak ditemukan.';
                } else {
                    try {
                        if ($id) {
                            $stmt = $pdo->prepare('UPDATE program_studi SET id_fakultas = :fakultas, kode_prodi = :kode, nama_prodi = :nama, jenjang = :jenjang WHERE id_prodi = :id');
                            $stmt->execute(['fakultas' => $idFakultas, 'kode' => $kode, 'nama' => $nama, 'jenjang' => $jenjang, 'id' => $id]);
                            $_SESSION['flash_prodi'] = 'Data program studi berhasil diperbarui.';
                        } else {
                            $stmt = $pdo->prepare('INSERT INTO program_studi (id_fakultas, kode_prodi, nama_prodi, jenjang) VALUES (:fakultas, :kode, :nama, :jenjang)');
                            $stmt->execute(['fakultas' => $idFakultas, 'kode' => $kode, 'nama' => $nama, 'jenjang' => $jenjang]);
                            $_SESSION['flash_prodi'] = 'Program studi berhasil ditambahkan.';
                        }
                        header('Location: index.php');
                        exit;
                    } catch (PDOException $e) {
                        $error = ($e->getCode() === '23000')
                            ? 'Kode program studi sudah digunakan.'
                            : 'Data gagal disimpan. Periksa kembali database.';
                    }
                }
            }
            $editData = [
                'id_prodi' => $id ?: '',
                'id_fakultas' => $idFakultas ?: '',
                'kode_prodi' => $kode,
                'nama_prodi' => $nama,
                'jenjang' => $jenjang
            ];
        } elseif ($action === 'delete') {
            $id = filter_var($_POST['id_prodi'] ?? '', FILTER_VALIDATE_INT);
            if (!$id) {
                $error = 'ID program studi tidak valid.';
            } else {
                try {
                    $stmt = $pdo->prepare('DELETE FROM program_studi WHERE id_prodi = :id');
                    $stmt->execute(['id' => $id]);
                    $_SESSION['flash_prodi'] = $stmt->rowCount()
                        ? 'Program studi berhasil dihapus.'
                        : 'Data program studi tidak ditemukan.';
                    header('Location: index.php');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Program studi tidak dapat dihapus karena masih digunakan oleh data akademik.';
                }
            }
        }
    }
}

$fakultas = $pdo->query('SELECT id_fakultas, kode_fakultas, nama_fakultas FROM fakultas ORDER BY nama_fakultas')->fetchAll();
$rows = $pdo->query(
    'SELECT p.id_prodi, p.kode_prodi, p.nama_prodi, p.jenjang, f.nama_fakultas
     FROM program_studi p
     INNER JOIN fakultas f ON f.id_fakultas = p.id_fakultas
     ORDER BY f.nama_fakultas, p.nama_prodi'
)->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Program Studi - UDI</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}
header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
header a{color:white}main{max-width:1100px;margin:32px auto;padding:0 20px}
.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.panel{background:#fff;border-radius:12px;padding:22px;margin-top:18px;box-shadow:0 5px 18px #17324d0d}
form.entry{display:grid;grid-template-columns:1fr 2fr 1fr 1fr auto;gap:12px;align-items:end}
label{display:block;font-weight:600;margin-bottom:7px}input,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;background:#fff}
button,.btn{display:inline-block;border:0;border-radius:8px;padding:11px 15px;background:#145da0;color:white;text-decoration:none;cursor:pointer;font-size:14px}
.btn.secondary{background:#64748b}.btn.danger,button.danger{background:#b42318}.actions{display:flex;gap:7px;align-items:center}
table{width:100%;border-collapse:collapse;margin-top:12px}th,td{text-align:left;padding:13px 10px;border-bottom:1px solid #e2e8f0}th{color:#475569;background:#f8fafc}
.notice{padding:12px;border-radius:8px;margin:14px 0;background:#e8f8ee;color:#176536}.error{background:#fff0f0;color:#a32121}
.inline{display:inline}small{color:#64748b}
@media(max-width:850px){form.entry{grid-template-columns:1fr 1fr}.table-wrap{overflow-x:auto}}
@media(max-width:520px){form.entry{grid-template-columns:1fr}}
</style>
</head>
<body>
<header><strong>UDI | Pengelolaan Program Studi</strong><span>Halo, <?= h_prodi($_SESSION['admin_nama'] ?? 'Admin') ?> · <a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header>
<main>
<div class="top"><div><h1>Data Program Studi</h1><small>Kelola program studi dan hubungkan dengan fakultas.</small></div><a class="btn secondary" href="../dashboard.php">← Kembali ke Dashboard</a></div>
<?php if ($success): ?><div class="notice"><?= h_prodi($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="notice error"><?= h_prodi($error) ?></div><?php endif; ?>

<section class="panel">
<h2><?= $editData ? 'Edit Program Studi' : 'Tambah Program Studi' ?></h2>
<?php if (!$fakultas): ?>
<p>Belum ada data fakultas. Tambahkan fakultas terlebih dahulu sebelum membuat program studi.</p>
<a class="btn" href="../fakultas/index.php">Kelola Fakultas</a>
<?php else: ?>
<form class="entry" method="post">
<input type="hidden" name="csrf_token" value="<?= h_prodi($csrf) ?>">
<input type="hidden" name="action" value="save">
<input type="hidden" name="id_prodi" value="<?= h_prodi($editData['id_prodi'] ?? '') ?>">
<div><label for="fakultas">Fakultas</label><select id="fakultas" name="id_fakultas" required><option value="">Pilih fakultas</option>
<?php foreach ($fakultas as $f): ?><option value="<?= (int)$f['id_fakultas'] ?>" <?= (string)($editData['id_fakultas'] ?? '') === (string)$f['id_fakultas'] ? 'selected' : '' ?>><?= h_prodi($f['kode_fakultas'].' - '.$f['nama_fakultas']) ?></option><?php endforeach; ?>
</select></div>
<div><label for="nama">Nama Program Studi</label><input id="nama" name="nama_prodi" maxlength="120" placeholder="Contoh: Teknologi Informasi" required value="<?= h_prodi($editData['nama_prodi'] ?? '') ?>"></div>
<div><label for="kode">Kode Prodi</label><input id="kode" name="kode_prodi" maxlength="15" placeholder="Contoh: TI" required value="<?= h_prodi($editData['kode_prodi'] ?? '') ?>"></div>
<div><label for="jenjang">Jenjang</label><select id="jenjang" name="jenjang" required><?php foreach (['D3','D4','S1','S2','S3'] as $j): ?><option value="<?= $j ?>" <?= ($editData['jenjang'] ?? 'S1') === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach; ?></select></div>
<div class="actions"><button type="submit"><?= $editData ? 'Simpan Perubahan' : 'Tambah Data' ?></button><?php if ($editData): ?><a class="btn secondary" href="index.php">Batal</a><?php endif; ?></div>
</form>
<?php endif; ?>
</section>

<section class="panel">
<h2>Daftar Program Studi</h2>
<div class="table-wrap"><table>
<thead><tr><th>No.</th><th>Kode</th><th>Nama Program Studi</th><th>Jenjang</th><th>Fakultas</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (!$rows): ?><tr><td colspan="6">Belum ada data program studi.</td></tr>
<?php else: foreach ($rows as $i => $row): ?>
<tr><td><?= $i + 1 ?></td><td><?= h_prodi($row['kode_prodi']) ?></td><td><?= h_prodi($row['nama_prodi']) ?></td><td><?= h_prodi($row['jenjang']) ?></td><td><?= h_prodi($row['nama_fakultas']) ?></td>
<td><div class="actions"><a class="btn" href="?edit=<?= (int)$row['id_prodi'] ?>">Edit</a>
<form class="inline" method="post" onsubmit="return confirm('Yakin ingin menghapus program studi ini?')">
<input type="hidden" name="csrf_token" value="<?= h_prodi($csrf) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_prodi" value="<?= (int)$row['id_prodi'] ?>">
<button class="danger" type="submit">Hapus</button></form></div></td></tr>
<?php endforeach; endif; ?>
</tbody></table></div>
</section>
</main></body></html>
