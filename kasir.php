
<?php
include 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');

if ($cari !== '') {
    $kata = mysqli_real_escape_string($koneksi, $cari);
    $query = mysqli_query($koneksi, "
        SELECT * FROM kasir
        WHERE id_kasir LIKE '%$kata%'
        OR nama_kasir LIKE '%$kata%'
        ORDER BY id_kasir DESC
    ");
} else {
    $query = mysqli_query($koneksi, "
        SELECT * FROM kasir ORDER BY id_kasir DESC
    ");
}

if (!$query) {
    die('Gagal mengambil data kasir. Periksa nama kolom tabel kasir.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Kasir | Toko Alat Tulis Ceria</title>
<style>
*{box-sizing:border-box}
body{
 margin:0;padding:25px;font-family:Arial,sans-serif;
 color:#25264b;background:linear-gradient(135deg,#eef2ff,#f8efff)
}
.container{max-width:1100px;margin:auto}
.hero{
 padding:30px;border-radius:22px;color:white;
 background:linear-gradient(120deg,#4432a5,#8065ed);
 box-shadow:0 12px 30px #4934a426
}
.hero h1{margin:0 0 10px;font-size:30px}
.hero p{margin:0;color:#e9e5ff}
.card{
 background:white;margin-top:22px;padding:24px;
 border-radius:20px;box-shadow:0 8px 28px #30306012
}
.toolbar{display:flex;gap:12px;flex-wrap:wrap;margin:20px 0}
input{
 flex:1;min-width:200px;padding:13px 15px;
 border:1px solid #dedff0;border-radius:11px;font-size:14px
}
.btn{
 display:inline-block;padding:12px 17px;border:0;
 border-radius:10px;text-decoration:none;font-weight:bold;
 cursor:pointer;background:#5c46cc;color:white
}
.btn:hover{opacity:.85}
.btn-light{background:#eeebff;color:#4934a4}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:400px}
th{background:#f1efff;color:#4c3ca3;text-align:left}
th,td{padding:15px;border-bottom:1px solid #eeeef7}
tbody tr:hover{background:#faf9ff}
.badge{
 display:inline-block;background:#eeebff;color:#4934a4;
 padding:6px 10px;border-radius:8px;font-size:12px;font-weight:bold
}
.empty{text-align:center;padding:30px;color:#777}
.footer{margin:18px 0;color:#777;font-size:13px}
</style>
</head>
<body>
<div class="container">
 <header class="hero">
  <h1>🧑‍💼 Data Kasir</h1>
  <p>Toko Alat Tulis Ceria · Kelola informasi petugas kasir.</p>
 </header>

 <section class="card">
  <h2>Daftar Kasir ✨</h2>
  <p>Data petugas yang melayani transaksi penjualan.</p>

  <div class="toolbar">
   <form method="GET" style="display:flex;gap:10px;flex:1;flex-wrap:wrap">
    <input type="text" name="cari"
     placeholder="Cari ID atau nama kasir..."
     value="<?= htmlspecialchars($cari) ?>">
    <button class="btn" type="submit">🔎 Cari</button>
    <a class="btn btn-light" href="kasir.php">Reset</a>
   </form>
  </div>

  <div class="table-wrap">
   <table>
    <thead>
     <tr>
      <th>No.</th>
      <th>ID Kasir</th>
      <th>Nama Kasir</th>
      <th>Status</th>
     </tr>
    </thead>
    <tbody>
    <?php if (mysqli_num_rows($query) > 0): ?>
     <?php $no=1; while($k=mysqli_fetch_assoc($query)): ?>
      <tr>
       <td><?= $no++ ?></td>
       <td><span class="badge">
        <?= htmlspecialchars($k['id_kasir']) ?>
       </span></td>
       <td><?= htmlspecialchars($k['nama_kasir']) ?></td>
       <td>Petugas Kasir</td>
      </tr>
     <?php endwhile; ?>
    <?php else: ?>
     <tr><td colspan="4" class="empty">Data kasir tidak ditemukan.</td></tr>
    <?php endif; ?>
    </tbody>
   </table>
  </div>

  <div class="footer">Toko Alat Tulis Ceria · Sistem Informasi Penjualan</div>
  <a href="index.php" class="btn btn-light">← Kembali ke Dashboard</a>
 </section>
</div>
</body>
</html>
