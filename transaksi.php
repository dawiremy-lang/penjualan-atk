
<?php
include 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');
$kata = mysqli_real_escape_string($koneksi, $cari);

$sql = "SELECT * FROM penjualan";

if ($cari !== '') {
    $sql .= " WHERE id_penjualan LIKE '%$kata%'
              OR id_pelanggan LIKE '%$kata%'
              OR id_kasir LIKE '%$kata%'";
}

$sql .= " ORDER BY tanggal DESC";
$query = mysqli_query($koneksi, $sql);

if (!$query) {
    die("Gagal mengambil data transaksi: " . mysqli_error($koneksi));
}

$totalData = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM penjualan");
$totalTransaksi = mysqli_fetch_assoc($totalData)['total'] ?? 0;

$dataHariIni = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM penjualan WHERE DATE(tanggal) = CURDATE()"
);
$totalHariIni = mysqli_fetch_assoc($dataHariIni)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaksi | Toko Alat Tulis Ceria</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    font-family: 'Poppins', sans-serif;
    color: #30264e;
    background: linear-gradient(135deg, #f4efff, #fff7fc, #eeebff);
    min-height: 100vh;
}

.container {
    max-width: 1200px;
    margin: auto;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 13px;
}

.logo {
    width: 52px;
    height: 52px;
    display: grid;
    place-items: center;
    border-radius: 17px;
    color: white;
    font-size: 25px;
    background: linear-gradient(135deg, #aa8bff, #6842c5);
    box-shadow: 0 8px 22px #7955d933;
}

.brand h2 {
    margin: 0;
    font-size: 18px;
}

.brand p {
    margin: 3px 0 0;
    color: #9389aa;
    font-size: 12px;
}

.label {
    padding: 10px 16px;
    border-radius: 30px;
    color: #6842b8;
    background: #eee7ff;
    font-size: 12px;
    font-weight: 700;
}

.hero {
    padding: 35px;
    border-radius: 26px;
    color: white;
    background: linear-gradient(115deg, #463184, #7956d7 65%, #a58df3);
    box-shadow: 0 15px 35px #6346a522;
}

.hero h1 {
    margin: 0 0 10px;
    font-size: 30px;
}

.hero p {
    margin: 0;
    color: #eee7ff;
    font-size: 14px;
    line-height: 1.8;
}

.stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    margin-top: 22px;
}

.stat {
    padding: 23px;
    background: white;
    border: 1px solid #f0eaf9;
    border-radius: 21px;
    box-shadow: 0 8px 28px #4c32780a;
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #8d84a2;
    font-size: 13px;
}

.stat-icon {
    display: grid;
    place-items: center;
    width: 45px;
    height: 45px;
    border-radius: 15px;
    background: #eee8ff;
    font-size: 21px;
}

.stat-number {
    margin-top: 12px;
    font-size: 31px;
    font-weight: 800;
}

.stat-note {
    margin-top: 5px;
    color: #a19ab1;
    font-size: 12px;
}

.card {
    margin-top: 23px;
    padding: 26px;
    border: 1px solid #f0eaf8;
    border-radius: 23px;
    background: white;
    box-shadow: 0 8px 30px #4c32780a;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.card-header h2 {
    margin: 0 0 5px;
    font-size: 21px;
}

.card-header p {
    margin: 0;
    color: #9389a8;
    font-size: 13px;
}

.toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 23px;
}

.search {
    display: flex;
    flex: 1;
    min-width: 250px;
    gap: 10px;
}

input {
    flex: 1;
    min-width: 100px;
    padding: 13px 15px;
    border: 1px solid #e8e1f3;
    border-radius: 12px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    background: #fdfbff;
}

input:focus {
    border-color: #9274ed;
    box-shadow: 0 0 0 3px #9274ed20;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 12px 17px;
    border: none;
    border-radius: 12px;
    text-decoration: none;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}

.btn:hover {
    transform: translateY(-2px);
}

.btn-primary {
    color: white;
    background: linear-gradient(120deg, #7654d6, #987af0);
    box-shadow: 0 6px 15px #7955d922;
}

.btn-soft {
    color: #6849bd;
    background: #f0ebff;
}

.table-wrap {
    width: 100%;
    overflow-x: auto;
    margin-top: 24px;
}

table {
    width: 100%;
    min-width: 600px;
    border-collapse: collapse;
}

th {
    padding: 16px 14px;
    color: #817493;
    background: #f8f5ff;
    text-align: left;
    font-size: 11px;
    letter-spacing: .5px;
    text-transform: uppercase;
}

td {
    padding: 17px 14px;
    border-bottom: 1px solid #f0edf6;
    font-size: 13px;
}

tbody tr:hover {
    background: #fcfaff;
}

.id {
    display: inline-block;
    padding: 7px 10px;
    border-radius: 9px;
    color: #6849bd;
    background: #f0ebff;
    font-weight: 700;
}

.date {
    color: #786e8d;
}

.empty {
    padding: 35px;
    text-align: center;
    color: #968ba9;
}

.footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 22px;
    color: #9389a8;
    font-size: 12px;
}

@media (max-width: 650px) {
    body {
        padding: 15px;
    }

    .hero {
        padding: 24px;
    }

    .hero h1 {
        font-size: 25px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .card {
        padding: 17px;
    }

    .search {
        min-width: 100%;
        flex-wrap: wrap;
    }

    .search input {
        flex-basis: 100%;
    }
}
</style>
</head>

<body>
<div class="container">

    <div class="navbar">
        <div class="brand">
            <div class="logo">✿</div>
            <div>
                <h2>Toko Alat Tulis Ceria</h2>
                <p>Sales Management System</p>
            </div>
        </div>
        <span class="label">✦ ADMIN DASHBOARD</span>
    </div>

    <section class="hero">
        <h1>Riwayat Transaksi ✨</h1>
        <p>Kelola dan pantau penjualan toko alat tulis dengan tampilan yang rapi, modern, dan mudah digunakan.</p>
    </section>

    <div class="stats">
        <div class="stat">
            <div class="stat-top">
                Total Seluruh Transaksi
                <span class="stat-icon">🧾</span>
            </div>
            <div class="stat-number"><?= number_format((int)$totalTransaksi) ?></div>
            <div class="stat-note">Data transaksi dalam database</div>
        </div>

        <div class="stat">
            <div class="stat-top">
                Transaksi Hari Ini
                <span class="stat-icon">🌷</span>
            </div>
            <div class="stat-number"><?= number_format((int)$totalHariIni) ?></div>
            <div class="stat-note">Transaksi pada tanggal hari ini</div>
        </div>
    </div>

    <section class="card">
        <div class="card-header">
            <div>
                <h2>Daftar Penjualan</h2>
                <p>Cari dan periksa riwayat transaksi toko.</p>
            </div>
        </div>

        <div class="toolbar">
            <form method="GET" class="search">
                <input
                    type="text"
                    name="cari"
                    placeholder="Cari ID transaksi, pelanggan, atau kasir..."
                    value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8') ?>"
                >
                <button type="submit" class="btn btn-primary">⌕ Cari</button>
                <a href="transaksi.php" class="btn btn-soft">Reset</a>
            </form>

            <a href="kasir_transaksi.php" class="btn btn-primary">＋ Transaksi Baru</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>ID Kasir</th>
                        <th>ID Pelanggan</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($t = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <span class="id">
                                <?= htmlspecialchars($t['id_penjualan'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td class="date">
                            <?= htmlspecialchars($t['tanggal'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td><?= htmlspecialchars($t['id_kasir'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($t['id_pelanggan'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty">
                            🌸 Belum ada transaksi yang cocok dengan pencarian.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="footer">
            <span>✿ Toko Alat Tulis Ceria · Penjualan lebih mudah</span>
            <a href="index.php" class="btn btn-soft">← Kembali ke Dashboard</a>
        </div>
    </section>

</div>
</body>
</html>
