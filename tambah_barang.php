
<?php
include 'koneksi.php';

$error = '';

if (isset($_POST['simpan'])) {
    $id_barang   = trim($_POST['id_barang']);
    $nama_barang = trim($_POST['nama_barang']);
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $foto        = null;

    if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) && $_FILES['foto']['size'] <= 2 * 1024 * 1024) {
            if (!is_dir('uploads')) {
                mkdir('uploads');
            }
            $foto = uniqid('brg_') . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto);
        } else {
            $error = "Foto harus JPG/PNG/WEBP, maksimal 2 MB.";
        }
    }

    if ($error === '') {
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO barang (id_barang, nama_barang, harga, stok, foto) VALUES (?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssdis", $id_barang, $nama_barang, $harga, $stok, $foto);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: barang.php");
                exit;
            } else {
                $error = "Gagal menyimpan barang. Pastikan ID barang belum digunakan.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Terjadi kesalahan saat menyiapkan penyimpanan data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang | Toko Alat Tulis Ceria</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6ff;
            color: #263252;
        }

        header {
            padding: 25px 20px;
            color: white;
            background: linear-gradient(135deg, #172554, #4f46e5, #8b5cf6);
        }

        .header-inner {
            max-width: 1000px;
            margin: auto;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            font-size: 36px;
            background: #ffffff25;
            padding: 12px;
            border-radius: 14px;
        }

        header h1 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        header p {
            margin: 0;
            color: #e0e7ff;
        }

        nav {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 14px;
            background: white;
            box-shadow: 0 4px 15px #0000000b;
        }

        nav a {
            color: #475569;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            padding: 11px 15px;
            border-radius: 9px;
        }

        nav a:hover {
            background: #4f46e5;
            color: white;
        }

        main {
            max-width: 750px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .judul {
            margin-bottom: 22px;
        }

        .judul h2 {
            margin: 0 0 10px;
            font-size: 27px;
        }

        .judul p {
            color: #64748b;
            line-height: 1.7;
            margin: 0;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            border: 1px solid #e8eaf5;
            box-shadow: 0 8px 25px #1e293b0d;
        }

        .form-card h3 {
            margin-top: 0;
            margin-bottom: 25px;
            padding-bottom: 17px;
            border-bottom: 1px solid #edf0f7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px #6366f120;
        }

        .petunjuk {
            display: block;
            margin-top: 7px;
            color: #64748b;
            font-size: 12px;
        }

        .error {
            margin-bottom: 20px;
            padding: 13px;
            border-radius: 9px;
            background: #fee2e2;
            color: #991b1b;
            line-height: 1.6;
        }

        .aksi {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 9px;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-simpan {
            color: white;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }

        .btn-simpan:hover {
            box-shadow: 0 5px 15px #4f46e540;
            transform: translateY(-2px);
        }

        .btn-kembali {
            color: #475569;
            background: #e2e8f0;
        }

        .btn-kembali:hover {
            background: #cbd5e1;
        }

        footer {
            margin-top: 45px;
            padding: 23px 15px;
            text-align: center;
            background: #172554;
            color: #e0e7ff;
            font-size: 13px;
            line-height: 1.8;
        }

        footer p {
            margin: 4px;
        }

        @media (max-width: 500px) {
            main {
                padding: 0 13px;
            }

            .form-card {
                padding: 20px;
            }

            header h1 {
                font-size: 21px;
            }

            .aksi .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="header-inner">
        <div class="logo">📚</div>
        <div>
            <h1>Toko Alat Tulis Ceria</h1>
            <p>Sistem Informasi Penjualan ATK</p>
        </div>
    </div>
</header>

<nav>
    <a href="index.php">🏠 Beranda</a>
    <a href="barang.php">📦 Data Barang</a>
    <a href="pelanggan.php">👥 Pelanggan</a>
    <a href="kasir.php">🧑‍💼 Kasir</a>
    <a href="transaksi.php">🧾 Transaksi</a>
</nav>

<main>
    <section class="judul">
        <h2>＋ Tambah Barang Baru</h2>
        <p>Isi formulir berikut untuk menambahkan barang ke dalam database toko.</p>
    </section>

    <section class="form-card">
        <h3>📦 Informasi Barang</h3>

        <?php if ($error !== '') { ?>
            <div class="error">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php } ?>

            <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="id_barang">ID Barang</label>
                <input
                    type="text"
                    id="id_barang"
                    name="id_barang"
                    maxlength="10"
                    placeholder="Contoh: B005"
                    value="<?= htmlspecialchars($_POST['id_barang'] ?? ''); ?>"
                    required
                >
                <span class="petunjuk">Gunakan ID unik untuk setiap barang.</span>
            </div>

            <div class="form-group">
                <label for="nama_barang">Nama Barang</label>
                <input
                    type="text"
                    id="nama_barang"
                    name="nama_barang"
                    maxlength="100"
                    placeholder="Contoh: Buku Tulis"
                    value="<?= htmlspecialchars($_POST['nama_barang'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="harga">Harga Barang (Rp)</label>
                <input
                    type="number"
                    id="harga"
                    name="harga"
                    min="0"
                    step="0.01"
                    placeholder="Contoh: 5000"
                    value="<?= htmlspecialchars($_POST['harga'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok</label>
                <input
                    type="number"
                    id="stok"
                    name="stok"
                    min="0"
                    step="1"
                    placeholder="Contoh: 50"
                    value="<?= htmlspecialchars($_POST['stok'] ?? ''); ?>"
                    required
                >
            </div>
            <div class="form-group">
            <label for="foto">Foto Barang</label>
            <input type="file" id="foto" name="foto" accept="image/*">
        </div>
            <div class="aksi">
                <button type="submit" name="simpan" class="btn btn-simpan">
                    💾 Simpan Barang
                </button>

                <a href="barang.php" class="btn btn-kembali">
                    ← Kembali
                </a>
            </div>
        </form>
    </section>
</main>

<footer>
    <p><strong>Toko Alat Tulis Ceria</strong></p>
    <p>Sistem Informasi Penjualan ATK &copy; 2026</p>
</footer>

</body>
</html>
