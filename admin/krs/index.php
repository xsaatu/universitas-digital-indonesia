<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/auth/check.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if (empty($_SESSION['csrf_krs'])) {
    $_SESSION['csrf_krs'] = bin2hex(random_bytes(32));
}

$csrf = $_SESSION['csrf_krs'];
$error = '';
$success = $_SESSION['flash_krs'] ?? '';
unset($_SESSION['flash_krs']);

function h_krs(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$selectedId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($csrf, $token)) {
        $error = 'Permintaan tidak valid. Muat ulang halaman.';
    } else {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'create') {
            $mahasiswa = filter_var($_POST['id_mahasiswa'] ?? '', FILTER_VALIDATE_INT);
            $tahun = filter_var($_POST['id_tahun_akademik'] ?? '', FILTER_VALIDATE_INT);
            $tanggal = trim((string) ($_POST['tanggal_pengisian'] ?? ''));
            $validDate = DateTime::createFromFormat('!Y-m-d', $tanggal);
            $tanggalValid = $validDate && $validDate->format('Y-m-d') === $tanggal;

            if (!$mahasiswa || !$tahun || !$tanggalValid) {
                $error = 'Mahasiswa, tahun akademik, dan tanggal pengisian wajib valid.';
            } else {
                try {
                    $statement = $pdo->prepare(
                        "INSERT INTO krs (id_mahasiswa, id_tahun_akademik, tanggal_pengisian, status)
                         VALUES (:mahasiswa, :tahun, :tanggal, 'Draft')"
                    );
                    $statement->execute([
                        'mahasiswa' => $mahasiswa,
                        'tahun' => $tahun,
                        'tanggal' => $tanggal,
                    ]);
                    $_SESSION['flash_krs'] = 'KRS berhasil dibuat.';
                    header('Location: index.php?id=' . (int) $pdo->lastInsertId());
                    exit;
                } catch (PDOException $exception) {
                    $error = 'KRS gagal dibuat. Mahasiswa mungkin sudah memiliki KRS pada tahun akademik tersebut.';
                }
            }
        } elseif ($action === 'add_schedule') {
            $krsId = filter_var($_POST['id_krs'] ?? '', FILTER_VALIDATE_INT);
            $jadwalId = filter_var($_POST['id_jadwal'] ?? '', FILTER_VALIDATE_INT);

            if (!$krsId || !$jadwalId) {
                $error = 'Pilih KRS dan jadwal kuliah yang valid.';
            } else {
                $check = $pdo->prepare(
                    'SELECT COUNT(*)
                     FROM krs k
                     JOIN jadwal_kuliah j ON j.id_tahun_akademik = k.id_tahun_akademik
                     WHERE k.id_krs = :krs AND j.id_jadwal = :jadwal'
                );
                $check->execute(['krs' => $krsId, 'jadwal' => $jadwalId]);

                if ((int) $check->fetchColumn() !== 1) {
                    $error = 'Jadwal harus berasal dari tahun akademik yang sama dengan KRS.';
                } else {
                    try {
                        $statement = $pdo->prepare(
                            'INSERT INTO krs_detail (id_krs, id_jadwal) VALUES (:krs, :jadwal)'
                        );
                        $statement->execute(['krs' => $krsId, 'jadwal' => $jadwalId]);
                        $_SESSION['flash_krs'] = 'Jadwal berhasil ditambahkan ke KRS.';
                        header('Location: index.php?id=' . $krsId);
                        exit;
                    } catch (PDOException $exception) {
                        $error = 'Jadwal sudah tercantum di KRS atau tidak dapat ditambahkan.';
                    }
                }
            }
            $selectedId = $krsId ?: $selectedId;
        } elseif ($action === 'remove_schedule') {
            $detailId = filter_var($_POST['id_krs_detail'] ?? '', FILTER_VALIDATE_INT);
            $krsId = filter_var($_POST['id_krs'] ?? '', FILTER_VALIDATE_INT);

            if ($detailId && $krsId) {
                $statement = $pdo->prepare(
                    'DELETE FROM krs_detail WHERE id_krs_detail = :detail AND id_krs = :krs'
                );
                $statement->execute(['detail' => $detailId, 'krs' => $krsId]);
                $_SESSION['flash_krs'] = 'Mata kuliah dihapus dari KRS.';
                header('Location: index.php?id=' . $krsId);
                exit;
            }
            $error = 'Data detail KRS tidak valid.';
        } elseif ($action === 'status') {
            $krsId = filter_var($_POST['id_krs'] ?? '', FILTER_VALIDATE_INT);
            $status = (string) ($_POST['status'] ?? '');

            if (!$krsId || !in_array($status, ['Draft', 'Diajukan', 'Disetujui', 'Ditolak'], true)) {
                $error = 'Status KRS tidak valid.';
            } else {
                $statement = $pdo->prepare('UPDATE krs SET status = :status WHERE id_krs = :krs');
                $statement->execute(['status' => $status, 'krs' => $krsId]);
                $_SESSION['flash_krs'] = 'Status KRS diperbarui.';
                header('Location: index.php?id=' . $krsId);
                exit;
            }
        } elseif ($action === 'delete') {
            $krsId = filter_var($_POST['id_krs'] ?? '', FILTER_VALIDATE_INT);

            if ($krsId) {
                try {
                    $statement = $pdo->prepare('DELETE FROM krs WHERE id_krs = :krs');
                    $statement->execute(['krs' => $krsId]);
                    $_SESSION['flash_krs'] = 'Data KRS berhasil dihapus.';
                    header('Location: index.php');
                    exit;
                } catch (PDOException $exception) {
                    $error = 'KRS tidak dapat dihapus karena memiliki data terkait.';
                }
            }
        }
    }
}

$students = $pdo->query(
    "SELECT id_mahasiswa, nim, nama_mahasiswa
     FROM mahasiswa
     WHERE status = 'Aktif'
     ORDER BY nama_mahasiswa"
)->fetchAll();

$years = $pdo->query(
    'SELECT id_tahun_akademik, tahun, semester, status
     FROM tahun_akademik
     ORDER BY tahun DESC, semester'
)->fetchAll();

$rows = $pdo->query(
    'SELECT k.id_krs, k.tanggal_pengisian, k.status,
            m.nim, m.nama_mahasiswa, t.tahun, t.semester,
            (SELECT COUNT(*) FROM krs_detail kd WHERE kd.id_krs = k.id_krs) AS jumlah_mk
     FROM krs k
     JOIN mahasiswa m ON m.id_mahasiswa = k.id_mahasiswa
     JOIN tahun_akademik t ON t.id_tahun_akademik = k.id_tahun_akademik
     ORDER BY k.id_krs DESC'
)->fetchAll();

$selected = null;
$details = [];
$available = [];

if ($selectedId) {
    $statement = $pdo->prepare(
        'SELECT k.*, m.nim, m.nama_mahasiswa, t.tahun, t.semester
         FROM krs k
         JOIN mahasiswa m ON m.id_mahasiswa = k.id_mahasiswa
         JOIN tahun_akademik t ON t.id_tahun_akademik = k.id_tahun_akademik
         WHERE k.id_krs = :id'
    );
    $statement->execute(['id' => $selectedId]);
    $selected = $statement->fetch();

    if ($selected) {
        $statement = $pdo->prepare(
            'SELECT kd.id_krs_detail, j.hari, j.jam_mulai, j.jam_selesai, j.ruang,
                    mk.kode_mk, mk.nama_mk, mk.sks, d.nama_dosen
             FROM krs_detail kd
             JOIN jadwal_kuliah j ON j.id_jadwal = kd.id_jadwal
             JOIN mata_kuliah mk ON mk.id_mk = j.id_mk
             JOIN dosen d ON d.id_dosen = j.id_dosen
             WHERE kd.id_krs = :id
             ORDER BY FIELD(j.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"),
                      j.jam_mulai'
        );
        $statement->execute(['id' => $selectedId]);
        $details = $statement->fetchAll();

        $statement = $pdo->prepare(
            'SELECT j.id_jadwal, j.hari, j.jam_mulai, j.jam_selesai, j.ruang,
                    mk.kode_mk, mk.nama_mk, mk.sks, d.nama_dosen
             FROM jadwal_kuliah j
             JOIN mata_kuliah mk ON mk.id_mk = j.id_mk
             JOIN dosen d ON d.id_dosen = j.id_dosen
             WHERE j.id_tahun_akademik = :tahun
               AND NOT EXISTS (
                   SELECT 1 FROM krs_detail kd
                   WHERE kd.id_krs = :krs AND kd.id_jadwal = j.id_jadwal
               )
             ORDER BY FIELD(j.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"),
                      j.jam_mulai'
        );
        $statement->execute([
            'tahun' => $selected['id_tahun_akademik'],
            'krs' => $selectedId,
        ]);
        $available = $statement->fetchAll();
    } else {
        $error = 'Data KRS tidak ditemukan.';
    }
}

$totalSks = array_sum(array_map(static fn(array $row): int => (int) $row['sks'], $details));
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola KRS - UDI</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; color: #183047; font-family: Arial, sans-serif; }
        header { background: #123f69; color: #fff; padding: 18px 5%; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        header a { color: #fff; }
        main { max-width: 1250px; margin: 30px auto; padding: 0 18px; }
        .panel { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 16px #17324d0d; margin: 18px 0; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; }
        label { display: block; font-weight: bold; margin: 10px 0 6px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px; }
        button, .btn { border: 0; background: #145da0; color: #fff; padding: 10px 14px; border-radius: 7px; cursor: pointer; text-decoration: none; display: inline-block; }
        button.danger { background: #b42318; }
        .muted { color: #64748b; }
        .msg, .err { padding: 12px; border-radius: 7px; }
        .msg { background: #dcfce7; color: #166534; }
        .err { background: #fee2e2; color: #991b1b; }
        .tablewrap { overflow: auto; }
        table { border-collapse: collapse; width: 100%; min-width: 700px; }
        th, td { text-align: left; padding: 11px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; }
        form.inline { display: inline; }
        .actions { display: flex; gap: 7px; align-items: center; flex-wrap: wrap; }
        .pill { padding: 4px 8px; border-radius: 20px; background: #e0f2fe; color: #075985; font-size: 12px; }
    </style>
</head>
<body>
<header>
    <strong>UDI | Kelola KRS</strong>
    <span><a href="../dashboard.php">Dashboard</a> &middot; <a href="../logout.php">Keluar</a></span>
</header>
<main>
    <h1>Kartu Rencana Studi (KRS)</h1>
    <p class="muted">Buat KRS mahasiswa, tambahkan jadwal kuliah, dan kelola status pengajuan.</p>

    <?php if ($success): ?>
        <p class="msg"><?= h_krs($success) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="err"><?= h_krs($error) ?></p>
    <?php endif; ?>

    <section class="panel">
        <h2>Buat KRS Baru</h2>
        <?php if (!$students || !$years): ?>
            <p class="muted">Tambahkan data mahasiswa aktif dan tahun akademik terlebih dahulu.</p>
        <?php else: ?>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= h_krs($csrf) ?>">
                <input type="hidden" name="action" value="create">
                <div class="grid">
                    <div>
                        <label for="id_mahasiswa">Mahasiswa</label>
                        <select id="id_mahasiswa" name="id_mahasiswa" required>
                            <option value="">Pilih mahasiswa</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= h_krs($student['id_mahasiswa']) ?>">
                                    <?= h_krs($student['nim'] . ' - ' . $student['nama_mahasiswa']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="id_tahun_akademik">Tahun Akademik</label>
                        <select id="id_tahun_akademik" name="id_tahun_akademik" required>
                            <option value="">Pilih periode</option>
                            <?php foreach ($years as $year): ?>
                                <option value="<?= h_krs($year['id_tahun_akademik']) ?>">
                                    <?= h_krs($year['tahun'] . ' - ' . $year['semester'] . ($year['status'] === 'Aktif' ? ' (Aktif)' : '')) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="tanggal_pengisian">Tanggal Pengisian</label>
                        <input id="tanggal_pengisian" type="date" name="tanggal_pengisian" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <p><button type="submit">Buat KRS</button></p>
            </form>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Daftar KRS</h2>
        <div class="tablewrap">
            <table>
                <thead>
                    <tr><th>Mahasiswa</th><th>Periode</th><th>Tanggal</th><th>Jumlah MK</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= h_krs($row['nim'] . ' - ' . $row['nama_mahasiswa']) ?></td>
                        <td><?= h_krs($row['tahun'] . ' / ' . $row['semester']) ?></td>
                        <td><?= h_krs($row['tanggal_pengisian']) ?></td>
                        <td><?= h_krs($row['jumlah_mk']) ?></td>
                        <td><span class="pill"><?= h_krs($row['status']) ?></span></td>
                        <td>
                            <div class="actions">
                                <a class="btn" href="index.php?id=<?= h_krs($row['id_krs']) ?>">Kelola</a>
                                <form class="inline" method="post" onsubmit="return confirm('Hapus data KRS ini?')">
                                    <input type="hidden" name="csrf_token" value="<?= h_krs($csrf) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_krs" value="<?= h_krs($row['id_krs']) ?>">
                                    <button class="danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?>
                    <tr><td colspan="6">Belum ada data KRS.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($selected): ?>
        <section class="panel">
            <h2>Detail KRS: <?= h_krs($selected['nim'] . ' - ' . $selected['nama_mahasiswa']) ?></h2>
            <p>
                Periode: <b><?= h_krs($selected['tahun'] . ' / ' . $selected['semester']) ?></b>
                &middot; Status: <b><?= h_krs($selected['status']) ?></b>
                &middot; Total SKS: <b><?= h_krs($totalSks) ?></b>
            </p>

            <form method="post" class="actions">
                <input type="hidden" name="csrf_token" value="<?= h_krs($csrf) ?>">
                <input type="hidden" name="action" value="status">
                <input type="hidden" name="id_krs" value="<?= h_krs($selectedId) ?>">
                <label for="status">Ubah status</label>
                <select id="status" name="status" style="width: auto;">
                    <?php foreach (['Draft', 'Diajukan', 'Disetujui', 'Ditolak'] as $statusOption): ?>
                        <option value="<?= h_krs($statusOption) ?>" <?= $selected['status'] === $statusOption ? 'selected' : '' ?>>
                            <?= h_krs($statusOption) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Simpan Status</button>
            </form>

            <h3>Jadwal yang Dipilih</h3>
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr><th>Kode / Mata Kuliah</th><th>SKS</th><th>Dosen</th><th>Hari &amp; Jam</th><th>Ruang</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($details as $detail): ?>
                        <tr>
                            <td><?= h_krs($detail['kode_mk'] . ' - ' . $detail['nama_mk']) ?></td>
                            <td><?= h_krs($detail['sks']) ?></td>
                            <td><?= h_krs($detail['nama_dosen']) ?></td>
                            <td><?= h_krs($detail['hari'] . ' ' . $detail['jam_mulai'] . '-' . $detail['jam_selesai']) ?></td>
                            <td><?= h_krs($detail['ruang']) ?></td>
                            <td>
                                <form method="post" onsubmit="return confirm('Hapus jadwal dari KRS?')">
                                    <input type="hidden" name="csrf_token" value="<?= h_krs($csrf) ?>">
                                    <input type="hidden" name="action" value="remove_schedule">
                                    <input type="hidden" name="id_krs" value="<?= h_krs($selectedId) ?>">
                                    <input type="hidden" name="id_krs_detail" value="<?= h_krs($detail['id_krs_detail']) ?>">
                                    <button class="danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$details): ?>
                        <tr><td colspan="6">Belum ada mata kuliah yang dipilih.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <h3>Tambah Jadwal Kuliah</h3>
            <?php if ($available): ?>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= h_krs($csrf) ?>">
                    <input type="hidden" name="action" value="add_schedule">
                    <input type="hidden" name="id_krs" value="<?= h_krs($selectedId) ?>">
                    <div class="grid">
                        <div>
                            <label for="id_jadwal">Pilih Jadwal</label>
                            <select id="id_jadwal" name="id_jadwal" required>
                                <option value="">Pilih jadwal</option>
                                <?php foreach ($available as $schedule): ?>
                                    <option value="<?= h_krs($schedule['id_jadwal']) ?>">
                                        <?= h_krs(
                                            $schedule['kode_mk'] . ' - ' . $schedule['nama_mk']
                                            . ' | ' . $schedule['sks'] . ' SKS'
                                            . ' | ' . $schedule['hari'] . ' ' . $schedule['jam_mulai'] . '-' . $schedule['jam_selesai']
                                            . ' | ' . $schedule['nama_dosen']
                                        ) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <p><button type="submit">Tambah ke KRS</button></p>
                </form>
            <?php else: ?>
                <p class="muted">Tidak ada jadwal lain yang tersedia pada periode ini. Pastikan jadwal kuliah sudah dibuat.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <p><a href="../dashboard.php">&larr; Kembali ke Dashboard</a></p>
</main>
</body>
</html>
