<?php

require_once dirname(__DIR__) . '/../config/database.php';

$pesan = "";

// Simpan data baru
if (isset($_POST['simpan'])) {
    $foto = $_FILES['foto'];    // Mengambil informasi gambar
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $pesan = $_POST['pesan'];

    // Memeriksa apakah file berhasil diterima
    if ($foto['error'] !== UPLOAD_ERR_OK) {
        exit('Upload gambar gagal!');
    }

    // Membuat batasan size file
    if ($foto['size'] > 5 * 1024 * 1024) {
        exit('Ukuran gambar maximal 5MB!');
    }

    // Memeriksa tipe gambar
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($foto['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) {
        exit('Format gambar tidak diizinkan!');
    }

    // Membuat nama file unik
    $namaFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    // Lokasi Penyimpanan
    $folder = __DIR__ . '/../../uploads/cerita/';
    $lokasi = $folder . $namaFile;

    // Memindahkan gambar ke folder uploads
    if (!move_uploaded_file($foto['tmp_name'], $lokasi)) {
        exit('Gagal menyimpan gambar!');
    }

    $sql = "INSERT INTO cerita (foto, nama, jabatan, pesan) VALUES (:foto, :nama, :jabatan, :pesan)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':foto' => $namaFile,
        ':nama' => $nama,
        ':jabatan' => $jabatan,
        ':pesan' => $pesan,
    ]);

    $pesan = "Data berhasil disimpan!";
}

// Hapus data
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];

    $stmt = $pdo->prepare("SELECT foto FROM cerita WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $dataFoto = $stmt->fetch();

    if ($dataFoto) {
        // Menghapus dari database
        $stmt = $pdo->prepare("DELETE FROM cerita WHERE id = :id");
        $stmt->execute([':id' => $id]);

        // Lokasi foto
        $lokasiFoto = __DIR__ .'/../../uploads/cerita/' . basename($dataFoto['foto']);

        // Menghapus foto dari folder
        if (is_file($lokasiFoto)) {
            unlink($lokasiFoto);
        }

        $pesan = "Data berhasil dihapus!";
    } else {
        $pesan = "Data tidak ditemukan!";
    }

}

// Ambil semua data untuk ditampilkan di tabel
$stmt = $pdo->query("SELECT * FROM cerita ORDER BY id ASC");
$data = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola - Cerita</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] ?>/assets/css/admin/cerita.css">
    <link rel="icon" type="image/png" href="<?= $_ENV['BASE_URL'] ?>/assets/image/Logo-UDI.png">
</head>
<body>
    <section class="cerita">
        <div class="container">
            <div class="row judul">
                <div class="col">
                    <h1>Cerita</h1>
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
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="foto">Foto Profile :</label>
                        <input type="file" name="foto" id="foto">
                    </div>

                    <div class="form-group">
                        <label for="nama">Nama :</label>
                        <input type="text" name="nama" id="nama" required>
                    </div>

                    <div class="form-group">
                        <label for="jabatan">Jabatan :</label>
                        <input type="text" name="jabatan" id="jabatan" required>
                    </div>

                    <div class="form-group">
                        <label for="pesan">Pesan :</label>
                        <textarea name="pesan" id="pesan" placeholder="Masukan pesan anda disini" required></textarea>
                    </div>

                    <button type="submit" name="simpan">Simpan</button>
                </form>
            </div>

            <div class="row data-cerita">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Pesan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data) == 0) { ?>
                            <tr>
                                <td colspan="6" class="kosong">Belum ada data cerita.</td>
                            </tr>
                        <?php } ?>

                        <?php foreach ($data as $no => $item) { ?>
                            <tr>
                                <td><?= $no + 1 ?></td>
                                <td><img src="<?= $_ENV['BASE_URL'] . '/uploads/cerita/' . $item['foto'] ?>" alt="Ini foto Profil"></td>
                                <td><?= $item['nama'] ?></td>
                                <td><?= $item['jabatan'] ?></td>
                                <td><?= $item['pesan'] ?></td>
                                <td class="form-action">
                                    <a href="edit_cerita.php?id=<?= $item['id'] ?>" class="tombol-edit">Edit</a>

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