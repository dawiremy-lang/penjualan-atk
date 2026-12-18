
<?php
include 'koneksi.php';

$id_barang = $_GET['id'] ?? '';

if ($id_barang == '') {
    die("ID barang tidak ditemukan!");
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM barang WHERE id_barang = ?");
mysqli_stmt_bind_param($stmt, "s", $id_barang);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data barang tidak ditemukan!");
}

$pesan_error = '';

if (isset($_POST['update'])) {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $harga = (float) ($_POST['harga'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);

    // Foto lama tetap digunakan jika tidak memilih foto baru
    $foto = $data['foto'] ?? '';

    if ($nama_barang === '' || $harga < 0 || $stok < 0) {
        $pesan_error = "Data barang tidak valid.";
    } else {

        // Periksa apakah pengguna memilih foto baru
        if (isset($_FILES['foto']) &&
            $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                $pesan_error = "Upload foto gagal.";
            } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
                $pesan_error = "Ukuran foto maksimal 2 MB.";
            } else {
                $tmp = $_FILES['foto']['tmp_name'];
                $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

                $tipeDiizinkan = [
                    'jpg' => 'image/jpeg',
                    'jpeg' => 'image/jpeg',
                    'png' => 'image/png',
                    'webp' => 'image/webp'
                ];

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $tmp);
                finfo_close($finfo);

                if (!isset($tipeDiizinkan[$ext]) ||
                    $tipeDiizinkan[$ext] !== $mime) {
                    $pesan_error = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
                } else {
                    $folder = __DIR__ . '/uploads/';

                    if (!is_dir($folder)) {
                        mkdir($folder, 0755, true);
                    }

                    $namaFile = bin2hex(random_bytes(12)) . '.' . $ext;

                    if (move_uploaded_file($tmp, $folder . $namaFile)) {
                        $foto = $namaFile;
                    } else {
                        $pesan_error = "Foto gagal disimpan ke folder uploads.";
                    }
                }
            }
        }

        if ($pesan_error === '') {
            $update = mysqli_prepare(
                $koneksi,
                "UPDATE barang
                 SET nama_barang = ?, harga = ?, stok = ?, foto = ?
                 WHERE id_barang = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "sdiss",
                $nama_barang,
                $harga,
                $stok,
                $foto,
                $id_barang
            );

            if (mysqli_stmt_execute($update)) {
                header("Location: barang.php");
                exit;
            } else {
                $pesan_error = "Gagal mengubah data barang.";
            }
        }
    }

    // Tampilkan kembali isian jika terjadi kesalahan
    $data['nama_barang'] = $nama_barang;
    $data['harga'] = $harga;
    $data['stok'] = $stok;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Barang - Toko Alat Tulis Ceria</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f4ff;
    color: #26324b;
}

header {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: white;
    padding: 25px 8%;
}

header h1 { margin: 0 0 8px; font-size: 27px; }
header p { margin: 0; }

nav {
    background: white;
    padding: 15px 8%;
    box-shadow: 0 3px 12px #0000000d;
}

nav a {
    color: #4f46e5;
    text-decoration: none;
    font-weight: bold;
    margin-right: 22px;
}

.container {
    max-width: 700px;
    margin: 35px auto;
    padding: 0 20px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 8px 25px #293c7712;
}

.card h2 { margin-top: 0; color: #4338ca; }
.deskripsi { color: #64748b; margin-bottom: 25px; }

label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #d8def0;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 15px;
}

input[readonly] {
    background: #f1f5f9;
    color: #64748b;
}

.foto-lama {
    width: 120px;
    height: 120px;
    object-fit: cover;
    display: block;
    border-radius: 12px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
}

.tombol {
    display: inline-block;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
    cursor: pointer;
}

.update {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: white;
}

.kembali {
    background: #e2e8f0;
    color: #334155;
    margin-left: 8px;
}

.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
}

footer {
    text-align: center;
    padding: 20px;
    color: #64748b;
}

@media(max-width:500px) {
    nav a {
        display: inline-block;
        margin: 5px 12px 5px 0;
    }
    .card { padding: 22px; }
}
</style>
</head>

<body>

<header>
    <h1>📚 Toko Alat Tulis Ceria</h1>
    <p>Sistem Informasi Penjualan Toko Alat Tulis</p>
</header>

<nav>
    <a href="index.php">Beranda</a>
    <a href="barang.php">Data Barang</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="kasir.php">Kasir</a>
    <a href="transaksi.php">Transaksi</a>
</nav>

<div class="container">
<div class="card">

    <h2>✏️ Edit Data Barang</h2>
    <p class="deskripsi">
        Ubah informasi barang atau tambahkan foto barang.
    </p>

    <?php if ($pesan_error !== ''): ?>
        <div class="error">
            <?= htmlspecialchars($pesan_error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>ID Barang</label>
        <input type="text"
               value="<?= htmlspecialchars($data['id_barang']) ?>"
               readonly>

        <label>Nama Barang</label>
        <input type="text"
               name="nama_barang"
               value="<?= htmlspecialchars($data['nama_barang']) ?>"
               maxlength="100"
               required>

        <label>Harga (Rp)</label>
        <input type="number"
               name="harga"
               value="<?= htmlspecialchars($data['harga']) ?>"
               min="0"
               step="0.01"
               required>

        <label>Stok Barang</label>
        <input type="number"
               name="stok"
               value="<?= htmlspecialchars($data['stok']) ?>"
               min="0"
               required>

        <label>Foto Barang Saat Ini</label>

        <?php
        $fotoLama = basename($data['foto'] ?? '');
        $pathFoto = __DIR__ . '/uploads/' . $fotoLama;
        ?>

        <?php if ($fotoLama !== '' && is_file($pathFoto)): ?>
            <img class="foto-lama"
                 src="uploads/<?= rawurlencode($fotoLama) ?>"
                 alt="Foto barang">
        <?php else: ?>
            <p>Belum ada foto barang.</p>
        <?php endif; ?>

        <label>Pilih Foto Baru</label>
        <input type="file"
               name="foto"
               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

        <p style="color:#64748b;font-size:12px;">
            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            Kosongkan jika tidak ingin mengganti foto.
        </p>

        <button type="submit" name="update" class="tombol update">
            💾 Update Barang
        </button>

        <a href="barang.php" class="tombol kembali">Kembali</a>

    </form>
</div>
</div>

<footer>
    &copy; 2026 Toko Alat Tulis Ceria | Sistem Informasi Penjualan
</footer>

</body>
</html>
