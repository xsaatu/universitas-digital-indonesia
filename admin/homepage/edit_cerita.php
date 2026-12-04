<?php

require_once dirname(__DIR__) . '/../config/database.php';
require_once dirname(__DIR__) . '/../config/env.php';

// Mengambil ID dari URL
$id = (int) $_GET['id'];

// Mengambil data cerita berdasarkan ID
$sql = "SELECT * FROM cerita WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$data = $stmt->fetch();

// Memeriksa apakah data ditemukan
if (!$data) {
    exit('Data cerita tidak ditemukan!');
}

// Proses update data
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $pesan = $_POST['pesan'];

    // Foto lama
    $namaFile = $data['foto'];

    // Jika pengguna memilih foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

        $foto = $_FILES['foto'];

        if ($foto['error'] !== UPLOAD_ERR_OK) {
            exit('Upload foto gagal!');
        }

        if ($foto['size'] > 5 * 1024 * 1024) {
            exit('Ukuran foto maksimal 5 MB!');
        }

        // Validasi tipe gambar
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

        // Membuat nama foto baru
        $namaFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        // Lokasi folder
        $folder = __DIR__ . '/../../uploads/cerita/';

        $lokasi = $folder . $namaFile;

        // Memindahkan foto baru
        if (!move_uploaded_file($foto['tmp_name'], $lokasi)) {
            exit('Gagal menyimpan foto baru!');
        }
    }

    // update
    $sql = "UPDATE cerita
            SET foto = :foto,
                nama = :nama,
                jabatan = :jabatan,
                pesan = :pesan
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':foto' => $namaFile,
        ':nama' => $nama,
        ':jabatan' => $jabatan,
        ':pesan' => $pesan,
        ':id' => $id
    ]);

    // Jika foto berubah, hapus foto lama
    if ($namaFile !== $data['foto']) {

        $fotoLama = __DIR__ . '/../../uploads/cerita/' . basename($data['foto']);

        if (is_file($fotoLama)) {
            unlink($fotoLama);
        }
    }

    header('Location: cerita.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Cerita</title>
    <link rel="stylesheet" href="<?= $_ENV['BASE_URL'] . '/assets/css/admin/edit_cerita.css' ?>">
    <link rel="icon" type="image/png" href="<?= $_ENV['BASE_URL'] ?>/assets/image/Logo-UDI.png">
</head>
<body>
    <section class="edit-cerita">
        <div class="container">
            <div class="header">
                <div>
                    <h1>Edit Cerita</h1>
                    <p>Perbarui informasi cerita mahasiswa dan alumni.</p>
                </div>

                <a href="cerita.php" class="btn-back">
                    &larr; Kembali
                </a>
            </div>

            <div class="form-card">
                <form action="" method="POST"
                      enctype="multipart/form-data">

                    <div class="form-group">
                        <label>Foto Profil</label>

                        <div class="foto-preview">
                            <img src="<?= $_ENV['BASE_URL'] ?>/uploads/cerita/<?= htmlspecialchars($data['foto']) ?>" alt="Foto profil" >
                        </div>

                        <input type="file" name="foto">

                        <small>Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>

                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="jabatan">Jabatan</label>
                        <input type="text" name="jabatan" id="jabatan" value="<?= htmlspecialchars($data['jabatan']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="pesan">Pesan</label>
                        <textarea name="pesan" id="pesan" required><?= htmlspecialchars($data['pesan']) ?></textarea>
                    </div>

                    <div class="form-action">
                        <a href="cerita.php" class="btn-cancel">
                            Batal
                        </a>

                        <button type="submit" name="update" class="btn-update">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</body>
</html>