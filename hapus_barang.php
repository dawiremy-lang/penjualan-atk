<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_barang = mysqli_real_escape_string(
        $koneksi,
        $_GET['id']
    );

    $query = mysqli_query(
        $koneksi,
        "DELETE FROM barang WHERE id_barang = '$id_barang'"
    );

    if ($query) {
        header("Location: barang.php");
        exit;
    } else {
        echo "Gagal menghapus barang: "
             . mysqli_error($koneksi);
    }
} else {
    echo "ID barang tidak ditemukan!";
}
?>