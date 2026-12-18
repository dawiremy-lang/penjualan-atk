
<?php
include 'koneksi.php';

$judul = "Status Pemeriksaan Aplikasi";

$daftarPemeriksaan = [
    [
        "nama" => "Aplikasi dapat dijalankan",
        "keterangan" => "Aplikasi terbuka melalui browser",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Migration/database siap",
        "keterangan" => "Database dan tabel tersedia",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "CRUD berfungsi",
        "keterangan" => "Tambah, lihat, ubah, dan hapus data",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Validation dan flashdata berfungsi",
        "keterangan" => "Validasi input dan pesan hasil proses",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Login/logout berfungsi",
        "keterangan" => "Pengguna dapat masuk dan keluar",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Authorization berfungsi",
        "keterangan" => "Hak akses pengguna dibatasi",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Pencarian dan pagination berfungsi",
        "keterangan" => "Pencarian data dan pembagian halaman",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Upload file berfungsi",
        "keterangan" => "File dapat diunggah dengan aman",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Keamanan dasar diperiksa",
        "keterangan" => "Input, akses, dan unggahan diperiksa",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Dokumentasi tersedia",
        "keterangan" => "Petunjuk penggunaan aplikasi tersedia",
        "status" => "Perlu diperiksa"
    ],
    [
        "nama" => "Demo/presentasi siap",
        "keterangan" => "Aplikasi siap didemonstrasikan",
        "status" => "Perlu diperiksa"
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?> - Toko Alat Tulis Ceria</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f0ff, #e8eaff);
            color: #30264b;
        }

        .container {
            max-width: 1050px;
            margin: auto;
        }

        .header {
            padding: 28px;
            border-radius: 22px;
            color: white;
            background: linear-gradient(135deg, #7c3aed, #6366f1);
            box-shadow: 0 12px 30px rgba(99, 102, 241, .2);
            margin-bottom: 24px;
        }

        .header h1 {
            margin: 0 0 10px;
            font-size: 27px;
        }

        .header p {
            margin: 0;
            line-height: 1.7;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(70, 50, 120, .08);
            margin-bottom: 22px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .progress-track {
            height: 10px;
            margin-top: 15px;
            background: #eee9f8;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #8b5cf6, #6366f1);
            transition: width .25s ease;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eeeaf5;
            vertical-align: middle;
        }

        th {
            background: #f7f4ff;
            color: #6241a5;
            font-size: 13px;
        }

        td small {
            display: block;
            margin-top: 5px;
            color: #77718a;
            line-height: 1.5;
        }

        input[type="checkbox"] {
            width: 19px;
            height: 19px;
            accent-color: #7c3aed;
            cursor: pointer;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff3d6;
            color: #8a5a00;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status.selesai {
            background: #dcfce7;
            color: #166534;
        }

        .catatan {
            color: #6f6880;
            font-size: 13px;
            line-height: 1.7;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 12px;
            font-weight: 600;
            margin: 5px 5px 0 0;
        }

        .btn-primary {
            background: #7c3aed;
            color: white;
        }

        .btn-light {
            background: #f0eaff;
            color: #6241a5;
        }

        footer {
            text-align: center;
            padding: 20px 10px;
            color: #77718a;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .header h1 {
                font-size: 22px;
            }

            .card {
                padding: 16px;
            }

            th, td {
                padding: 12px 9px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <header class="header">
        <h1>📋 Status Pemeriksaan Aplikasi</h1>
        <p>
            Toko Alat Tulis Ceria<br>
            Periksa setiap komponen sebelum aplikasi dipresentasikan.
        </p>
    </header>

    <section class="card">
        <div class="progress-info">
            <strong>Progres pemeriksaan</strong>
            <span id="progressText">0 dari 11 selesai</span>
        </div>

        <div class="progress-track">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <p class="catatan">
            Centang hanya komponen yang sudah diuji dan benar-benar berfungsi.
            Status centang pada halaman ini hanya tersimpan selama halaman dibuka.
        </p>
    </section>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Komponen pemeriksaan</th>
                        <th>Checklist</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($daftarPemeriksaan as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <strong><?= htmlspecialchars($item["nama"]) ?></strong>
                            <small>
                                <?= htmlspecialchars($item["keterangan"]) ?>
                            </small>
                        </td>
                        <td>
                            <input
                                type="checkbox"
                                class="check-item"
                                aria-label="<?= htmlspecialchars($item["nama"]) ?>"
                            >
                        </td>
                        <td>
                            <span class="status">Perlu diperiksa</span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <h3>👩‍💻 Informasi Pembuat</h3>
        <p><strong>Nama:</strong> Hermelina Reni Dawir</p>
        <p><strong>NPM:</strong> 202511098</p>
        <p><strong>Program Studi:</strong> Informatika</p>

        <a href="index.php" class="btn btn-primary">
            ← Kembali ke Dashboard
        </a>

        <a href="index.php?halaman=tentang" class="btn btn-light">
            Tentang Aplikasi
        </a>
    </section>

    <footer>
        © <?= date("Y") ?> Toko Alat Tulis Ceria
        · Status Pemeriksaan Aplikasi
    </footer>

</div>

<script>
    const checks = document.querySelectorAll(".check-item");
    const progressText = document.getElementById("progressText");
    const progressBar = document.getElementById("progressBar");

    function updateProgress() {
        let selesai = 0;

        checks.forEach(function(check) {
            const row = check.closest("tr");
            const status = row.querySelector(".status");

            if (check.checked) {
                selesai++;
                status.textContent = "Selesai diperiksa";
                status.classList.add("selesai");
            } else {
                status.textContent = "Perlu diperiksa";
                status.classList.remove("selesai");
            }
        });

        progressText.textContent =
            selesai + " dari " + checks.length + " selesai";

        progressBar.style.width =
            (selesai / checks.length * 100) + "%";
    }

    checks.forEach(function(check) {
        check.addEventListener("change", updateProgress);
    });

    updateProgress();
</script>

</body>
</html>
