
<?php
session_start();
require_once 'koneksi.php';

$error = '';

if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_pengguna, nama_pengguna, username, password, role
             FROM pengguna
             WHERE username = ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $pengguna = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);

        if ($pengguna && password_verify($password, $pengguna['password'])) {
            session_regenerate_id(true);

            $_SESSION['id_pengguna'] = $pengguna['id_pengguna'];
            $_SESSION['nama_pengguna'] = $pengguna['nama_pengguna'];
            $_SESSION['username'] = $pengguna['username'];
            $_SESSION['role'] = $pengguna['role'];

            header('Location: index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Toko Alat Tulis Ceria</title>
<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 20px;
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg, #eee8ff, #e6efff);
    color: #30205f;
}
.login-card {
    width: 100%;
    max-width: 410px;
    padding: 35px;
    background: white;
    border-radius: 22px;
    box-shadow: 0 15px 45px #30205f18;
}
.logo {
    width: 65px;
    height: 65px;
    display: grid;
    place-items: center;
    margin: 0 auto 18px;
    border-radius: 19px;
    background: linear-gradient(135deg, #8b68ff, #5584f8);
    font-size: 32px;
}
h1 { margin: 0; text-align: center; font-size: 25px; }
.subtitle {
    margin: 10px 0 25px;
    text-align: center;
    color: #85849e;
    font-size: 13px;
    line-height: 1.7;
}
label {
    display: block;
    margin: 16px 0 7px;
    font-size: 13px;
    font-weight: 600;
}
input {
    width: 100%;
    padding: 13px;
    border: 1px solid #e4dff2;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
}
input:focus { border-color: #7048e8; }
button {
    width: 100%;
    margin-top: 22px;
    padding: 14px;
    border: 0;
    border-radius: 10px;
    color: white;
    background: linear-gradient(100deg, #7048e8, #477df5);
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
}
button:hover { opacity: .92; }
.error {
    margin: 15px 0;
    padding: 12px;
    border-radius: 9px;
    color: #a61b35;
    background: #fff0f2;
    font-size: 13px;
}
.footer {
    margin-top: 24px;
    text-align: center;
    color: #85849e;
    font-size: 11px;
}
</style>
</head>
<body>
<div class="login-card">
    <div class="logo">✏️</div>
    <h1>Selamat Datang!</h1>
    <p class="subtitle">Login ke aplikasi Toko Alat Tulis Ceria</p>

    <?php if ($error !== '') { ?>
        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php } ?>

    <form method="POST" action="login.php">
        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            autocomplete="username"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="current-password"
            required
        >

        <button type="submit">Login Sekarang →</button>
    </form>

    <div class="footer">
        © 2026 Toko Alat Tulis Ceria
    </div>
</div>
</body>
</html>
