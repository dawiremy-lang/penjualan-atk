
<?php
include 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');
$cari_sql = mysqli_real_escape_string($koneksi, $cari);

if ($cari !== '') {
    $sql = "SELECT * FROM barang
            WHERE id_barang LIKE '%$cari_sql%'
            OR nama_barang LIKE '%$cari_sql%'
            ORDER BY nama_barang ASC";
} else {
    $sql = "SELECT * FROM barang ORDER BY nama_barang ASC";
}

$query = mysqli_query($koneksi, $sql);

if (!$query) {
    die("Gagal mengambil data barang: " .
        htmlspecialchars(mysqli_error($koneksi)));
}

$total_barang = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Barang | Toko Alat Tulis Ceria</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    padding: 30px;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f5f4fc;
    color: #292448;
}

.container { max-width: 1200px; margin: auto; }

.header {
    padding: 28px;
    color: white;
    background: linear-gradient(120deg, #30205f, #7657f5, #438cff);
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(91,65,190,.18);
}

.header h1 { margin: 0 0 10px; }
.header p { margin: 0; color: #eeeaff; line-height: 1.7; }

.navigation {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 22px 0;
}

.navigation a {
    padding: 11px 16px;
    color: #5541b5;
    background: white;
    border: 1px solid #e8e3fa;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.navigation a:hover { color: white; background: #6d4aff; }

.panel {
    padding: 25px;
    background: white;
    border: 1px solid #ece9f8;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(45,32,90,.04);
}

.panel-heading {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}

.panel-heading h2 { margin: 0 0 7px; font-size: 21px; }
.panel-heading p { margin: 0; color: #85819e; font-size: 13px; }

.total {
    padding: 12px 16px;
    color: #6046d5;
    background: #f0ecff;
    border-radius: 12px;
    font-size: 13px;
    font-weight: bold;
}

.search-form {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
}

.search-form input {
    flex: 1;
    min-width: 200px;
    padding: 13px 15px;
    border: 1px solid #ded9f0;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
}

.btn {
    display: inline-block;
    padding: 12px 16px;
    border: none;
    border-radius: 10px;
    text-decoration: none;
    text-align: center;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
}

.btn-search { color: white; background: #6d4aff; }
.btn-reset { color: #5541b5; background: #f0ecff; }
.btn-add { color: white; background: linear-gradient(120deg,#6d4aff,#438cff); }

.table-wrapper { overflow-x: auto; }

table {
    width: 100%;
    border-collapse: collapse;
    white-space: nowrap;
}

th {
    padding: 15px 13px;
    color: #716b91;
    background: #f7f5fd;
    text-align: left;
    font-size: 11px;
    letter-spacing: .5px;
}

td {
    padding: 13px;
    border-bottom: 1px solid #f0eef7;
    font-size: 13px;
    vertical-align: middle;
}

tbody tr:hover { background: #fbfaff; }

.badge-id {
    display: inline-block;
    padding: 7px 10px;
    color: #6548d8;
    background: #f0ecff;
    border-radius: 7px;
    font-weight: bold;
}

.harga { color: #25835c; font-weight: bold; }

.stok {
    display: inline-block;
    padding: 6px 10px;
    color: #2467b9;
    background: #eaf3ff;
    border-radius: 8px;
    font-weight: bold;
}

.stok-habis { color: #b42318; background: #ffebe9; }

.foto-barang {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e8e3fa;
    background: #f7f5fd;
}

.tanpa-foto {
    display: inline-flex;
    width: 65px;
    height: 65px;
    align-items: center;
    justify-content: center;
    color: #85819e;
    background: #f0ecff;
    border-radius: 10px;
    font-size: 11px;
    text-align: center;
}

.actions { display: flex; gap: 7px; }

.btn-edit { color: #5a42c4; background: #eee9ff; }
.btn-delete { color: #b42318; background: #ffebe9; }

.empty {
    padding: 35px 15px;
    color: #85819e;
    text-align: center;
    line-height: 1.8;
}

.footer {
    padding: 22px 0 5px;
    color: #918ca8;
    text-align: center;
    font-size: 12px;
}

@media(max-width:600px) {
    body { padding: 15px; }
    .header { padding: 22px; }
    .panel { padding: 16px; }
    .search-form input { min-width: 100%; }
}
</style>
</head>

<body>
<div class="container">

<header class="header">
    <h1>📚 Data Barang</h1>
    <p>Toko Alat Tulis Ceria — kelola persediaan barang dengan mudah, cepat, dan praktis.</p>
</header>

<nav class="navigation">
    <a href="index.php">🏠 Dashboard</a>
    <a href="barang.php">📦 Data Barang</a>
    <a href="pelanggan.php">👥 Pelanggan</a>
    <a href="kasir.php">👩‍💼 Data Kasir</a>
    <a href="transaksi.php">🧾 Transaksi</a>
</nav>

<main class="panel">

<div class="panel-heading">
    <div>
        <h2>Daftar Persediaan</h2>
        <p>Cari dan kelola semua barang yang tersedia.</p>
    </div>
    <div class="total">📦 <?= $total_barang ?> barang ditemukan</div>
</div>

<form class="search-form" method="GET" action="barang.php">
    <input
        type="text"
        name="cari"
        placeholder="🔎 Cari ID atau nama barang..."
        value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8') ?>"
    >
    <button class="btn btn-search" type="submit">Cari Barang</button>
    <a class="btn btn-reset" href="barang.php">Reset</a>
    <a class="btn btn-add" href="tambah_barang.php">+ Tambah Barang</a>
</form>

<div class="table-wrapper">
<table>
<thead>
<tr>
    <th>NO.</th>
    <th>FOTO</th>
    <th>ID BARANG</th>
    <th>NAMA BARANG</th>
    <th>HARGA</th>
    <th>STOK</th>
    <th>AKSI</th>
</tr>
</thead>

<tbody>
<?php if ($total_barang > 0): ?>
    <?php $no = 1; ?>
    <?php while ($row = mysqli_fetch_assoc($query)): ?>
    <tr>
        <td><?= $no++ ?></td>

        <td>
        <?php
        $namaFoto = basename($row['foto'] ?? '');
        $lokasiFoto = __DIR__ . '/uploads/' . $namaFoto;
        ?>
        <?php if ($namaFoto !== '' && is_file($lokasiFoto)): ?>
            <img
                class="foto-barang"
                src="uploads/<?= rawurlencode($namaFoto) ?>"
                alt="Foto <?= htmlspecialchars($row['nama_barang']) ?>"
            >
        <?php else: ?>
            <span class="tanpa-foto">Belum ada foto</span>
        <?php endif; ?>
        </td>

        <td>
            <span class="badge-id">
                <?= htmlspecialchars($row['id_barang']) ?>
            </span>
        </td>

        <td><strong><?= htmlspecialchars($row['nama_barang']) ?></strong></td>

        <td class="harga">
            Rp <?= number_format((float)$row['harga'], 0, ',', '.') ?>
        </td>

        <td>
            <span class="stok <?= (int)$row['stok'] <= 0 ? 'stok-habis' : '' ?>">
                <?= (int)$row['stok'] ?> unit
            </span>
        </td>

        <td>
            <div class="actions">
                <a class="btn btn-edit"
                   href="edit_barang.php?id=<?= urlencode($row['id_barang']) ?>">
                   ✏️ Edit
                </a>

                <a class="btn btn-delete"
                   href="hapus_barang.php?id=<?= urlencode($row['id_barang']) ?>"
                   onclick="return confirm('Yakin ingin menghapus barang ini?')">
                   🗑️ Hapus
                </a>
            </div>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="7" class="empty">
            <div style="font-size:35px;">🔍</div>
            <strong>Barang tidak ditemukan</strong><br>
            Coba gunakan ID atau nama barang yang berbeda.
        </td>
    </tr>
<?php endif; ?>
</tbody>
</table>
</div>

</main>

<footer class="footer">
    © 2026 Toko Alat Tulis Ceria · Sistem Informasi Penjualan
</footer>

</div>
</body>
</html>
