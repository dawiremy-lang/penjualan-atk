
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

function hitungData($koneksi, $tabel) {
    $tabelValid = ['barang', 'pelanggan', 'kasir', 'penjualan'];

    if (!in_array($tabel, $tabelValid, true)) {
        return 0;
    }

    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS total FROM `$tabel`"
    );

    if (!$hasil) {
        return 0;
    }

    $data = mysqli_fetch_assoc($hasil);
    return (int) $data['total'];
}

$totalBarang = hitungData($koneksi, 'barang');
$totalPelanggan = hitungData($koneksi, 'pelanggan');
$totalKasir = hitungData($koneksi, 'kasir');
$totalTransaksi = hitungData($koneksi, 'penjualan');

$namaPengguna = htmlspecialchars(
    $_SESSION['username'] ?? 'Admin',
    ENT_QUOTES,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Alat Tulis Ceria</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f5ff;
            color: #25264b;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            padding: 28px 18px;
            background: linear-gradient(180deg, #5145cd, #30266f);
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 38px;
            line-height: 1.5;
        }

        .brand span {
            display: block;
            font-size: 12px;
            font-weight: normal;
            color: #dedaff;
        }

        .menu-label {
            font-size: 11px;
            color: #c9c3ff;
            margin: 20px 10px 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            color: #f4f2ff;
            text-decoration: none;
            padding: 13px 12px;
            margin-bottom: 7px;
            border-radius: 10px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.19);
        }

        .main {
            margin-left: 245px;
            padding: 32px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .muted {
            color: #777995;
            font-size: 14px;
        }

        .admin {
            background: white;
            border-radius: 12px;
            padding: 12px 18px;
            box-shadow: 0 4px 18px #25264b0c;
        }

        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 28px;
            box-shadow: 0 8px 30px #30266f12;
        }

        .hero-text {
            padding: 34px;
            align-self: center;
        }

        .tag {
            display: inline-block;
            background: #eeebff;
            color: #5543c7;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .hero h2 {
            font-size: 29px;
            line-height: 1.3;
            margin-bottom: 13px;
        }

        .hero h2 span {
            color: #7058dc;
        }

        .hero-text p {
            color: #777995;
            line-height: 1.8;
            font-size: 14px;
        }

        .hero img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
        }

        .section-title {
            font-size: 19px;
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 30px;
        }

        .stat {
            background: white;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 5px 20px #30266f0b;
            border-bottom: 4px solid #7560df;
        }

        .stat .icon {
            font-size: 27px;
            margin-bottom: 13px;
        }

        .stat .number {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat .label {
            color: #777995;
            font-size: 13px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .card {
            display: block;
            background: white;
            border-radius: 15px;
            padding: 22px;
            text-decoration: none;
            color: #25264b;
            box-shadow: 0 5px 20px #30266f0b;
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px #30266f18;
        }

        .card .icon {
            font-size: 29px;
            margin-bottom: 12px;
        }

        .card h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .card p {
            color: #777995;
            font-size: 13px;
            line-height: 1.6;
        }

        .footer {
            text-align: center;
            padding: 30px 0 10px;
            color: #8a8ba3;
            font-size: 12px;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .stats,
            .cards {
                grid-template-columns: 1fr;
            }

            .hero-text {
                padding: 24px;
            }

            .hero h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        📚 Toko Alat Tulis Ceria
        <span>Teman belajar setiap hari</span>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="index.php" class="active">🏠 Dashboard</a>
    <a href="barang.php">📦 Data Barang</a>
    <a href="pelanggan.php">👥 Data Pelanggan</a>
    <a href="kasir.php">🧑‍💼 Data Kasir</a>
    <a href="transaksi.php">🧾 Transaksi Penjualan</a>

    <div class="menu-label">LAINNYA</div>

    <a href="index.php#tentang">ℹ️ Tentang Aplikasi</a>
    <a href="logout.php"
       onclick="return confirm('Apakah kamu yakin ingin keluar?')">
       🚪 Logout
    </a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Dashboard Utama ✨</h1>
            <p class="muted">Ringkasan pengelolaan Toko Alat Tulis Ceria</p>
        </div>

        <div class="admin">
            👋 Halo, <strong><?= $namaPengguna ?></strong>
        </div>
    </div>

    <section class="hero">
        <div class="hero-text">
            <span class="tag">SELAMAT DATANG 👋</span>

            <h2>
                Toko Alat Tulis <span>Ceria!</span>
            </h2>

            <p>
                Kelola barang, pelanggan, kasir, dan transaksi
                dengan lebih mudah dalam satu aplikasi.
                Lengkap, rapi, dan praktis untuk kebutuhan belajar.
            </p>
        </div>

        <div>
            <img
                src="images/alat_tulis.jpeg"
                alt="Koleksi buku, pulpen, pensil, dan alat tulis"
            >
        </div>
    </section>

    <h2 class="section-title">📊 Ringkasan Data</h2>

    <section class="stats">
        <div class="stat">
            <div class="icon">📦</div>
            <div class="number"><?= $totalBarang ?></div>
            <div class="label">Jenis Data Barang</div>
        </div>

        <div class="stat">
            <div class="icon">👥</div>
            <div class="number"><?= $totalPelanggan ?></div>
            <div class="label">Data Pelanggan</div>
        </div>

        <div class="stat">
            <div class="icon">🧑‍💼</div>
            <div class="number"><?= $totalKasir ?></div>
            <div class="label">Data Kasir</div>
        </div>

        <div class="stat">
            <div class="icon">🧾</div>
            <div class="number"><?= $totalTransaksi ?></div>
            <div class="label">Data Penjualan</div>
        </div>
    </section>

    <h2 class="section-title">🚀 Akses Cepat</h2>

    <section class="cards">
        <a href="barang.php" class="card">
            <div class="icon">📚</div>
            <h3>Data Barang</h3>
            <p>Lihat dan kelola daftar alat tulis yang tersedia.</p>
        </a>

        <a href="pelanggan.php" class="card">
            <div class="icon">🛍️</div>
            <h3>Data Pelanggan</h3>
            <p>Kelola informasi pelanggan toko.</p>
        </a>

        <a href="kasir.php" class="card">
            <div class="icon">💼</div>
            <h3>Data Kasir</h3>
            <p>Kelola informasi petugas kasir.</p>
        </a>

        <a href="transaksi.php" class="card">
            <div class="icon">🧾</div>
            <h3>Transaksi Penjualan</h3>
            <p>Lihat dan kelola data penjualan toko.</p>
        </a>

        <div class="card" id="tentang">
            <div class="icon">💜</div>
            <h3>Tentang Aplikasi</h3>
            <p>
                Toko Alat Tulis Ceria adalah aplikasi
                pengelolaan penjualan alat tulis.
            </p>
        </div>

        <div class="card">
            <div class="icon">🎓</div>
            <h3>Identitas Pembuat</h3>
            <p>
                Hermelina Reni Dawir<br>
                NPM: 202511098<br>
                Program Studi Informatika
            </p>
        </div>
    </section>

    <div class="footer">
        © <?= date('Y') ?> Toko Alat Tulis Ceria
        · Dibuat untuk pembelajaran Informatika
    </div>

</main>

</body>
</html>
