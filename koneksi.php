
<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_penjualan_atk"
);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi database berhasil!";
?>
