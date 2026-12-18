
<?php
session_start();
require_once 'koneksi.php';

$pesan = '';
$jenisPesan = '';
$pelangganTerpilih = '';
$kasirTerpilih = '';

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

// Ambil data untuk pilihan pada formulir
$pelanggan = mysqli_query(
    $koneksi,
    "SELECT id_pelanggan, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan"
);

$kasir = mysqli_query(
    $koneksi,
    "SELECT id_kasir, nama_kasir FROM kasir ORDER BY nama_kasir"
);

$barang = mysqli_query(
    $koneksi,
    "SELECT id_barang, nama_barang, harga, stok FROM barang ORDER BY nama_barang"
);

if (!$pelanggan || !$kasir || !$barang) {
    die("Gagal mengambil data. Periksa nama kolom dan tabel database: "
        . e(mysqli_error($koneksi)));
}

$daftarPelanggan = mysqli_fetch_all($pelanggan, MYSQLI_ASSOC);
$daftarKasir = mysqli_fetch_all($kasir, MYSQLI_ASSOC);
$daftarBarang = mysqli_fetch_all($barang, MYSQLI_ASSOC);

// Simpan transaksi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pelangganTerpilih = trim($_POST['id_pelanggan'] ?? '');
    $kasirTerpilih = trim($_POST['id_kasir'] ?? '');
    $barangDipilih = $_POST['id_barang'] ?? [];
    $jumlahDipilih = $_POST['jumlah'] ?? [];

    $keranjang = [];
    $total = 0;

    if ($pelangganTerpilih === '' || $kasirTerpilih === '') {
        $pesan = 'Pilih pelanggan dan kasir terlebih dahulu.';
        $jenisPesan = 'error';
    } elseif (!is_array($barangDipilih) || !is_array($jumlahDipilih)) {
        $pesan = 'Data barang tidak valid.';
        $jenisPesan = 'error';
    } else {
        foreach ($barangDipilih as $i => $idBarang) {
            $idBarang = trim((string)$idBarang);
            $jumlah = filter_var(
                $jumlahDipilih[$i] ?? 0,
                FILTER_VALIDATE_INT
            );

            // Baris barang yang tidak dipilih akan dilewati
            if ($idBarang === '') {
                continue;
            }

            if ($jumlah === false || $jumlah < 1) {
                $pesan = 'Jumlah barang harus minimal 1.';
                $jenisPesan = 'error';
                break;
            }

            $stmt = mysqli_prepare(
                $koneksi,
                "SELECT nama_barang, harga, stok
                 FROM barang
                 WHERE id_barang = ?"
            );

            mysqli_stmt_bind_param($stmt, 's', $idBarang);
            mysqli_stmt_execute($stmt);
            $hasilBarang = mysqli_stmt_get_result($stmt);
            $dataBarang = mysqli_fetch_assoc($hasilBarang);
            mysqli_stmt_close($stmt);

            if (!$dataBarang) {
                $pesan = 'Ada barang yang tidak ditemukan.';
                $jenisPesan = 'error';
                break;
            }

            if ($jumlah > (int)$dataBarang['stok']) {
                $pesan = 'Stok ' . $dataBarang['nama_barang']
                    . ' tidak mencukupi. Stok tersedia: '
                    . $dataBarang['stok'] . '.';
                $jenisPesan = 'error';
                break;
            }

            // Gabungkan barang yang sama agar stok tidak dihitung ganda
            if (isset($keranjang[$idBarang])) {
                $keranjang[$idBarang]['jumlah'] += $jumlah;
            } else {
                $keranjang[$idBarang] = [
                    'id_barang' => $idBarang,
                    'nama_barang' => $dataBarang['nama_barang'],
                    'harga' => (float)$dataBarang['harga'],
                    'stok' => (int)$dataBarang['stok'],
                    'jumlah' => $jumlah
                ];
            }
        }

        if ($jenisPesan !== 'error' && count($keranjang) === 0) {
            $pesan = 'Pilih minimal satu barang untuk transaksi.';
            $jenisPesan = 'error';
        }

        // Periksa stok setelah semua barang dengan ID yang sama digabung
        if ($jenisPesan !== 'error') {
            foreach ($keranjang as $item) {
                if ($item['jumlah'] > $item['stok']) {
                    $pesan = 'Stok ' . $item['nama_barang']
                        . ' tidak mencukupi.';
                    $jenisPesan = 'error';
                    break;
                }

                $total += $item['harga'] * $item['jumlah'];
            }
        }

        // Pastikan pelanggan dan kasir benar-benar tersedia
        if ($jenisPesan !== 'error') {
            $cekPelanggan = mysqli_prepare(
                $koneksi,
                "SELECT id_pelanggan FROM pelanggan WHERE id_pelanggan = ?"
            );
            mysqli_stmt_bind_param(
                $cekPelanggan, 's', $pelangganTerpilih
            );
            mysqli_stmt_execute($cekPelanggan);
            $pelangganValid = mysqli_stmt_get_result($cekPelanggan);
            $validPelanggan = mysqli_num_rows($pelangganValid) > 0;
            mysqli_stmt_close($cekPelanggan);

            $cekKasir = mysqli_prepare(
                $koneksi,
                "SELECT id_kasir FROM kasir WHERE id_kasir = ?"
            );
            mysqli_stmt_bind_param(
                $cekKasir, 's', $kasirTerpilih
            );
            mysqli_stmt_execute($cekKasir);
            $kasirValid = mysqli_stmt_get_result($cekKasir);
            $validKasir = mysqli_num_rows($kasirValid) > 0;
            mysqli_stmt_close($cekKasir);

            if (!$validPelanggan || !$validKasir) {
                $pesan = 'Pelanggan atau kasir tidak ditemukan.';
                $jenisPesan = 'error';
            }
        }
    }

    if ($jenisPesan !== 'error' && count($keranjang) > 0) {
        mysqli_begin_transaction($koneksi);

        try {
            // ID transaksi unik
            $idPenjualan = 'TRX' . date('YmdHis')
                . random_int(100, 999);

            $tanggal = date('Y-m-d H:i:s');

            $stmtJual = mysqli_prepare(
                $koneksi,
                "INSERT INTO penjualan
                (id_penjualan, tanggal, id_kasir, id_pelanggan)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmtJual,
                'ssss',
                $idPenjualan,
                $tanggal,
                $kasirTerpilih,
                $pelangganTerpilih
            );

            if (!mysqli_stmt_execute($stmtJual)) {
                throw new Exception(mysqli_stmt_error($stmtJual));
            }
            mysqli_stmt_close($stmtJual);

            foreach ($keranjang as $item) {
                // Kurangi stok hanya jika stok masih mencukupi
                $stmtStok = mysqli_prepare(
                    $koneksi,
                    "UPDATE barang
                     SET stok = stok - ?
                     WHERE id_barang = ? AND stok >= ?"
                );

                $qty = $item['jumlah'];
                mysqli_stmt_bind_param(
                    $stmtStok,
                    'isi',
                    $qty,
                    $item['id_barang'],
                    $qty
                );

                if (!mysqli_stmt_execute($stmtStok)
                    || mysqli_stmt_affected_rows($stmtStok) !== 1) {
                    throw new Exception(
                        'Stok barang berubah atau tidak mencukupi: '
                        . $item['nama_barang']
                    );
                }
                mysqli_stmt_close($stmtStok);

                $subtotal = $item['harga'] * $item['jumlah'];

                // Tabel detail_penjualan diasumsikan memiliki
                // kolom id_penjualan, id_barang, jumlah, subtotal
                $stmtDetail = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO detail_penjualan
                    (id_penjualan, id_barang, jumlah, subtotal)
                    VALUES (?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmtDetail,
                    'ssid',
                    $idPenjualan,
                    $item['id_barang'],
                    $qty,
                    $subtotal
                );

                if (!mysqli_stmt_execute($stmtDetail)) {
                    throw new Exception(mysqli_stmt_error($stmtDetail));
                }
                mysqli_stmt_close($stmtDetail);
            }

            mysqli_commit($koneksi);

            header(
                'Location: transaksi.php?berhasil='
                . urlencode($idPenjualan)
            );
            exit;

        } catch (Throwable $err) {
            mysqli_rollback($koneksi);
            $pesan = 'Transaksi gagal disimpan. '
                . $err->getMessage();
            $jenisPesan = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Transaksi Baru | Toko Alat Tulis Ceria</title>
<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    padding: 25px;
    font-family: Arial, sans-serif;
    color: #352754;
    background: linear-gradient(135deg, #f4efff, #fff7fc, #eeebff);
}

.container { max-width: 1000px; margin: auto; }

.header {
    padding: 28px;
    color: white;
    border-radius: 22px;
    background: linear-gradient(120deg, #463184, #7956d7, #a58df3);
    margin-bottom: 22px;
}

.header h1 { margin: 0 0 10px; }
.header p { margin: 0; line-height: 1.7; color: #eee7ff; }

.card {
    background: white;
    padding: 25px;
    margin-bottom: 20px;
    border-radius: 20px;
    box-shadow: 0 8px 28px #4c32780a;
}

label {
    display: block;
    margin: 15px 0 7px;
    font-weight: bold;
    font-size: 14px;
}

select, input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ded5f1;
    border-radius: 10px;
    background: #fdfbff;
    font-size: 14px;
}

.grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.item {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid #eee8f8;
}

.btn {
    display: inline-block;
    padding: 12px 17px;
    border: 0;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
    font-size: 13px;
    margin-top: 15px;
}

.primary {
    background: linear-gradient(120deg, #7654d6, #987af0);
    color: white;
}

.secondary { background: #f0ebff; color: #6849bd; }

.alert {
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 18px;
    line-height: 1.6;
}

.error { background: #ffe8ed; color: #9d2342; }

.total {
    padding: 18px;
    margin-top: 18px;
    border-radius: 12px;
    background: #f3eeff;
    font-size: 18px;
    font-weight: bold;
}

@media (max-width: 650px) {
    body { padding: 12px; }
    .grid { grid-template-columns: 1fr; gap: 0; }
    .card { padding: 17px; }
    .item { grid-template-columns: 1fr 100px; }
}
</style>
</head>
<body>
<div class="container">

    <header class="header">
        <h1>🧾 Transaksi Penjualan</h1>
        <p>Toko Alat Tulis Ceria — Masukkan penjualan barang dengan mudah.</p>
    </header>

    <section class="card">
        <h2>Informasi Transaksi</h2>

        <?php if ($pesan !== ''): ?>
            <div class="alert <?= e($jenisPesan) ?>">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="grid">
                <div>
                    <label for="id_pelanggan">Pelanggan</label>
                    <select name="id_pelanggan" id="id_pelanggan" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php foreach ($daftarPelanggan as $p): ?>
                            <option
                                value="<?= e($p['id_pelanggan']) ?>"
                                <?= $pelangganTerpilih === $p['id_pelanggan']
                                    ? 'selected' : '' ?>>
                                <?= e($p['nama_pelanggan']) ?>
                                (<?= e($p['id_pelanggan']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="id_kasir">Kasir</label>
                    <select name="id_kasir" id="id_kasir" required>
                        <option value="">-- Pilih Kasir --</option>
                        <?php foreach ($daftarKasir as $k): ?>
                            <option
                                value="<?= e($k['id_kasir']) ?>"
                                <?= $kasirTerpilih === $k['id_kasir']
                                    ? 'selected' : '' ?>>
                                <?= e($k['nama_kasir']) ?>
                                (<?= e($k['id_kasir']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <h2 style="margin-top:30px">Pilih Barang</h2>
            <p>Pilih barang dan isi jumlah yang dibeli. Baris kosong akan dilewati.</p>

            <?php for ($i = 0; $i < 5; $i++): ?>
                <div class="item">
                    <div>
                        <label>Barang <?= $i + 1 ?></label>
                        <select name="id_barang[]">
                            <option value="">-- Pilih Barang --</option>
                            <?php foreach ($daftarBarang as $b): ?>
                                <option value="<?= e($b['id_barang']) ?>">
                                    <?= e($b['nama_barang']) ?>
                                    — Rp <?= number_format((float)$b['harga'], 0, ',', '.') ?>
                                    (Stok: <?= e($b['stok']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label>Jumlah</label>
                        <input type="number" name="jumlah[]" min="1" value="1">
                    </div>
                </div>
            <?php endfor; ?>

            <div class="total">
                Total akan dihitung otomatis saat transaksi disimpan.
            </div>

            <button type="submit" class="btn primary">
                💾 Simpan Transaksi
            </button>

            <a href="transaksi.php" class="btn secondary">
                Lihat Riwayat Transaksi
            </a>

            <a href="index.php" class="btn secondary">
                Kembali ke Dashboard
            </a>
        </form>
    </section>
</div>
</body>
</html>
