
<?php
require_once 'koneksi.php';

$username = 'admin';
$passwordBaru = 'CeriaATK2026!';

$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE pengguna SET password = ? WHERE username = ?"
);

mysqli_stmt_bind_param($stmt, 'ss', $hash, $username);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) >= 0) {
    echo "Password admin berhasil diperbarui!";
} else {
    echo "Gagal memperbarui password.";
}

mysqli_stmt_close($stmt);
?>
