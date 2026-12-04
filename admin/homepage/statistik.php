<?php

require_once dirname(__DIR__) . '/../config/database.php';

$pesan = "";

// Simpan data baru
if (isset($_POST['simpan'])) {
    $jumlah_fakultas = $_POST['jumlah_fakultas'];
    $jumlah_prodi = $_POST['jumlah_prodi'];
    $jumlah_mahasiswa = $_POST['jumlah_mahasiswa'];
    $jumlah_dosen = $_POST['jumlah_dosen'];

    $sql = "INSERT INTO statistik (jumlah_fakultas, jumlah_prodi, jumlah_mahasiswa, jumlah_dosen) VALUES (:jumlah_fakultas, :jumlah_prodi, :jumlah_mahasiswa, :jumlah_dosen)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':jumlah_fakultas' => $jumlah_fakultas,
        ':jumlah_prodi' => $jumlah_prodi,
        ':jumlah_mahasiswa' => $jumlah_mahasiswa,
        ':jumlah_dosen' => $jumlah_dosen,
    ]);

    $pesan = "Data berhasil ditambahkan!";
}

// Hapus data
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM statistik WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $pesan = "Data berhasil dihapus!";
}

// Ambil semua data untuk ditampilkan di tabel
$stmt = $pdo->query("SELECT * FROM statistik ORDER BY id DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola - Statistik</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>/assets/css/admin/statistik.css">
    <link rel="icon" type="image/png" href="<?= $_ENV['BASE_URL'] ?>/assets/image/Logo-UDI.png">
</head>
<body>
    <section class="statistik">
        <div class="container">
            <div class="row judul">
                <div class="col">
                    <h1>Statistik</h1>
                </div>
                <div class="col back">
                    <a href="../dashboard.php"><span>&#8592</span> Dashboard</a>
                </div>
            </div>

            <?php if ($pesan != "") { ?>
                <div class="row pesan">
                    <p><?= $pesan ?></p>
                </div>
            <?php } ?>

            <div class="row tambah-data">
                <form action="" method="post">
                    <div class="form-group">
                        <label for="jumlah_fakultas">Jumlah Fakultas :</label>
                        <input type="number" name="jumlah_fakultas" id="jumlah_fakultas" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_prodi">Jumlah Prodi :</label>
                        <input type="number" name="jumlah_prodi" id="jumlah_prodi" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_mahasiswa">Jumlah Mahasiswa :</label>
                        <input type="text" name="jumlah_mahasiswa" id="jumlah_mahasiswa" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_dosen">Jumlah Dosen :</label>
                        <input type="number" name="jumlah_dosen" id="jumlah_dosen" min="0" required>
                    </div>

                    <button type="submit" name="simpan">Simpan</button>
                </form>
            </div>

            <div class="row data-statistik">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jumlah Fakultas</th>
                            <th>Jumlah Prodi</th>
                            <th>Jumlah Mahasiswa</th>
                            <th>Jumlah Dosen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data) == 0) { ?>
                            <tr>
                                <td colspan="5" class="kosong">Belum ada data statistik.</td>
                            </tr>
                        <?php } ?>

                        <?php foreach ($data as $no => $item) { ?>
                            <tr>
                                <td><?= $no + 1 ?></td>
                                <td><?= $item['jumlah_fakultas'] ?></td>
                                <td><?= $item['jumlah_prodi'] ?></td>
                                <td><?= $item['jumlah_mahasiswa'] ?></td>
                                <td><?= $item['jumlah_dosen'] ?></td>
                                <td>
                                    <form action="" method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <button type="submit" name="hapus" class="tombol-hapus">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>
</html>