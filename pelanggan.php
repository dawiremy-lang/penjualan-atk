
<?php
include 'koneksi.php';

$pesan = '';
$jenis_pesan = 'success';

// Tambah pelanggan
if (isset($_POST['tambah'])) {
    $id = trim($_POST['id_pelanggan']);
    $nama = trim($_POST['nama_pelanggan']);
    $telepon = trim($_POST['no_telepon']);
    $alamat = trim($_POST['alamat']);

    if ($id !== '' && $nama !== '') {
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_telepon, alamat)
             VALUES (?, ?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssss', $id, $nama, $telepon, $alamat);

            if (mysqli_stmt_execute($stmt)) {
                header('Location: pelanggan.php?status=tambah');
                exit;
            } else {
                $pesan = 'Gagal menambah pelanggan. Pastikan ID belum digunakan dan nama kolom sesuai database.';
                $jenis_pesan = 'error';
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $pesan = 'ID pelanggan dan nama wajib diisi.';
        $jenis_pesan = 'error';
    }
}

// Hapus pelanggan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM pelanggan WHERE id_pelanggan = ?"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $id);

        if (mysqli_stmt_execute($stmt)) {
            header('Location: pelanggan.php?status=hapus');
            exit;
        } else {
            $pesan = 'Pelanggan tidak dapat dihapus. Data mungkin sudah digunakan dalam transaksi.';
            $jenis_pesan = 'error';
        }
        mysqli_stmt_close($stmt);
    }
}

// Ambil data pelanggan
$query = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan ASC");

if (!$query) {
    die('Gagal membaca data pelanggan. Periksa nama tabel dan kolom database.');
}

function e($nilai) {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'tambah') {
        $pesan = 'Pelanggan berhasil ditambahkan!';
    } elseif ($_GET['status'] === 'hapus') {
        $pesan = 'Data pelanggan berhasil dihapus.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan | Toko Alat Tulis Ceria</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f2ff;
            color: #292445;
        }
        .header {
            background: linear-gradient(135deg, #5145cd, #8764e8);
            color: white;
            padding: 25px 6%;
        }
        .header h1 { margin: 0 0 8px; }
        .header p { margin: 0; opacity: .9; }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 18px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 5px 22px #33247712;
            margin-bottom: 22px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d9d4ee;
            border-radius: 9px;
            font: inherit;
        }
        textarea { min-height: 80px; resize: vertical; }
        .full { grid-column: 1 / -1; }
        .btn {
            display: inline-block;
            border: 0;
            border-radius: 9px;
            padding: 11px 16px;
            background: #5b4bd8;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }
        .btn:hover { opacity: .88; }
        .btn-gray { background: #77738b; }
        .btn-red { background: #d94c67; }
        .notice {
            padding: 13px 16px;
            border-radius: 9px;
            background: #e3f8eb;
            color: #17683a;
            margin-bottom: 18px;
        }
        .notice.error { background: #ffebee; color: #a52238; }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }
        th, td {
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #eeeaf7;
        }
        th { background: #f0edff; color: #5145a8; }
        .actions { display: flex; gap: 7px; }
        .empty { text-align: center; padding: 28px; color: #77738b; }
        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
            .card { padding: 17px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Data Pelanggan</h1>
        <p>Toko Alat Tulis Ceria · Kelola data pelanggan dengan mudah</p>
    </header>

    <main class="container">
        <div class="topbar">
            <div>
                <h2>Daftar Pelanggan</h2>
                <p>Tambahkan dan lihat informasi pelanggan toko.</p>
            </div>
            <a class="btn btn-gray" href="index.php">← Kembali ke Dashboard</a>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="notice <?= $jenis_pesan === 'error' ? 'error' : '' ?>">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <h2>＋ Tambah Pelanggan</h2>
            <form method="POST" action="pelanggan.php">
                <div class="form-grid">
                    <div>
                        <label for="id_pelanggan">ID Pelanggan *</label>
                        <input id="id_pelanggan" name="id_pelanggan"
                               placeholder="Contoh: P002" required>
                    </div>
                    <div>
                        <label for="nama_pelanggan">Nama Pelanggan *</label>
                        <input id="nama_pelanggan" name="nama_pelanggan"
                               placeholder="Masukkan nama pelanggan" required>
                    </div>
                    <div>
                        <label for="no_telepon">Nomor Telepon</label>
                        <input id="no_telepon" name="no_telepon"
                               placeholder="Masukkan nomor telepon">
                    </div>
                    <div>
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat"
                                  placeholder="Masukkan alamat pelanggan"></textarea>
                    </div>
                    <div class="full">
                        <button class="btn" type="submit" name="tambah">
                            Simpan Pelanggan
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <section class="card">
            <h2>📋 Data Pelanggan Tersimpan</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Pelanggan</th>
                            <th>Nama Pelanggan</th>
                            <th>Nomor Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($row['id_pelanggan'] ?? '') ?></td>
                                <td><?= e($row['nama_pelanggan'] ?? '') ?></td>
                                <td><?= e($row['no_telepon'] ?? '') ?></td>
                                <td><?= e($row['alamat'] ?? '') ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-red"
                                           href="pelanggan.php?hapus=<?= urlencode($row['id_pelanggan']) ?>"
                                           onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data pelanggan. Silakan isi formulir di atas.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
