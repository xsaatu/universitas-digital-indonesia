<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if (empty($_SESSION['csrf_fakultas'])) {
    $_SESSION['csrf_fakultas'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_fakultas'];
$error = '';
$success = $_SESSION['flash_fakultas'] ?? '';
unset($_SESSION['flash_fakultas']);

$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editData = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT id_fakultas, kode_fakultas, nama_fakultas FROM fakultas WHERE id_fakultas = :id');
    $stmt->execute(['id' => $editId]);
    $editData = $stmt->fetch();
    if (!$editData) {
        $error = 'Data fakultas yang ingin diedit tidak ditemukan.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrf, $postedToken)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'save') {
            $id = filter_var($_POST['id_fakultas'] ?? '', FILTER_VALIDATE_INT);
            $kode = strtoupper(trim($_POST['kode_fakultas'] ?? ''));
            $nama = trim($_POST['nama_fakultas'] ?? '');

            if ($kode === '' || $nama === '') {
                $error = 'Kode fakultas dan nama fakultas wajib diisi.';
            } elseif (strlen($kode) > 10 || strlen($nama) > 120) {
                $error = 'Kode maksimal 10 karakter dan nama maksimal 120 karakter.';
            } else {
                try {
                    if ($id) {
                        $stmt = $pdo->prepare('UPDATE fakultas SET kode_fakultas = :kode, nama_fakultas = :nama WHERE id_fakultas = :id');
                        $stmt->execute(['kode' => $kode, 'nama' => $nama, 'id' => $id]);
                        $_SESSION['flash_fakultas'] = 'Data fakultas berhasil diperbarui.';
                    } else {
                        $stmt = $pdo->prepare('INSERT INTO fakultas (kode_fakultas, nama_fakultas) VALUES (:kode, :nama)');
                        $stmt->execute(['kode' => $kode, 'nama' => $nama]);
                        $_SESSION['flash_fakultas'] = 'Fakultas baru berhasil ditambahkan.';
                    }
                    header('Location: index.php');
                    exit;
                } catch (PDOException $e) {
                    $error = ($e->getCode() === '23000')
                        ? 'Kode fakultas sudah digunakan. Gunakan kode yang berbeda.'
                        : 'Data gagal disimpan. Periksa kembali database.';
                }
            }
            $editData = ['id_fakultas' => $id ?: '', 'kode_fakultas' => $kode, 'nama_fakultas' => $nama];
        } elseif ($action === 'delete') {
            $id = filter_var($_POST['id_fakultas'] ?? '', FILTER_VALIDATE_INT);
            if (!$id) {
                $error = 'ID fakultas tidak valid.';
            } else {
                try {
                    $stmt = $pdo->prepare('DELETE FROM fakultas WHERE id_fakultas = :id');
                    $stmt->execute(['id' => $id]);
                    $_SESSION['flash_fakultas'] = $stmt->rowCount()
                        ? 'Data fakultas berhasil dihapus.'
                        : 'Data fakultas tidak ditemukan.';
                    header('Location: index.php');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Fakultas tidak dapat dihapus karena masih digunakan oleh program studi.';
                }
            }
        }
    }
}

$rows = $pdo->query(
    'SELECT f.id_fakultas, f.kode_fakultas, f.nama_fakultas,
            COUNT(p.id_prodi) AS jumlah_prodi
     FROM fakultas f
     LEFT JOIN program_studi p ON p.id_fakultas = f.id_fakultas
     GROUP BY f.id_fakultas, f.kode_fakultas, f.nama_fakultas
     ORDER BY f.nama_fakultas ASC'
)->fetchAll();

function h($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Fakultas - UDI</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#183047;font-family:Arial,sans-serif}
header{background:#123f69;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
header a{color:white}main{max-width:1100px;margin:32px auto;padding:0 20px}
.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.panel{background:#fff;border-radius:12px;padding:22px;margin-top:18px;box-shadow:0 5px 18px #17324d0d}
form.entry{display:grid;grid-template-columns:1fr 2fr auto;gap:12px;align-items:end}
label{display:block;font-weight:600;margin-bottom:7px}input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px}
button,.btn{display:inline-block;border:0;border-radius:8px;padding:11px 15px;background:#145da0;color:white;text-decoration:none;cursor:pointer;font-size:14px}
.btn.secondary{background:#64748b}.btn.danger,button.danger{background:#b42318}.actions{display:flex;gap:7px;align-items:center}
table{width:100%;border-collapse:collapse;margin-top:12px}th,td{text-align:left;padding:13px 10px;border-bottom:1px solid #e2e8f0}th{color:#475569;background:#f8fafc}
.notice{padding:12px;border-radius:8px;margin:14px 0;background:#e8f8ee;color:#176536}.error{background:#fff0f0;color:#a32121}
.inline{display:inline}small{color:#64748b}
@media(max-width:700px){form.entry{grid-template-columns:1fr} .table-wrap{overflow-x:auto}}
</style>
</head>
<body>
<header><strong>UDI | Pengelolaan Fakultas</strong><span>Halo, <?= h($_SESSION['admin_nama'] ?? 'Admin') ?> · <a href="../dashboard.php">Dashboard</a> · <a href="../logout.php">Keluar</a></span></header>
<main>
<div class="top"><div><h1>Data Fakultas</h1><small>Tambah, ubah, dan kelola data fakultas universitas.</small></div><a class="btn secondary" href="../dashboard.php">← Kembali ke Dashboard</a></div>

<?php if ($success): ?><div class="notice"><?= h($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="notice error"><?= h($error) ?></div><?php endif; ?>

<section class="panel">
<h2><?= $editData ? 'Edit Fakultas' : 'Tambah Fakultas' ?></h2>
<form class="entry" method="post">
<input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
<input type="hidden" name="action" value="save">
<input type="hidden" name="id_fakultas" value="<?= h($editData['id_fakultas'] ?? '') ?>">
<div><label for="kode">Kode Fakultas</label><input id="kode" name="kode_fakultas" maxlength="10" placeholder="Contoh: FTI" required value="<?= h($editData['kode_fakultas'] ?? '') ?>"></div>
<div><label for="nama">Nama Fakultas</label><input id="nama" name="nama_fakultas" maxlength="120" placeholder="Contoh: Fakultas Teknologi Informasi" required value="<?= h($editData['nama_fakultas'] ?? '') ?>"></div>
<div class="actions"><button type="submit"><?= $editData ? 'Simpan Perubahan' : 'Tambah Data' ?></button><?php if ($editData): ?><a class="btn secondary" href="index.php">Batal</a><?php endif; ?></div>
</form>
</section>

<section class="panel">
<h2>Daftar Fakultas</h2>
<div class="table-wrap"><table>
<thead><tr><th>No.</th><th>Kode</th><th>Nama Fakultas</th><th>Jumlah Prodi</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (!$rows): ?><tr><td colspan="5">Belum ada data fakultas. Silakan tambahkan melalui formulir di atas.</td></tr>
<?php else: foreach ($rows as $i => $row): ?>
<tr>
<td><?= $i + 1 ?></td><td><?= h($row['kode_fakultas']) ?></td><td><?= h($row['nama_fakultas']) ?></td><td><?= (int) $row['jumlah_prodi'] ?></td>
<td><div class="actions"><a class="btn" href="?edit=<?= (int) $row['id_fakultas'] ?>">Edit</a>
<form class="inline" method="post" onsubmit="return confirm('Yakin ingin menghapus fakultas ini?')">
<input type="hidden" name="csrf_token" value="<?= h($csrf) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_fakultas" value="<?= (int) $row['id_fakultas'] ?>">
<button class="danger" type="submit">Hapus</button></form></div></td>
</tr>
<?php endforeach; endif; ?>
</tbody></table></div>
</section>
</main></body></html>
