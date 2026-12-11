<?php
// Modul bagian 5.3 - Menguji koneksi database
require_once __DIR__ . '/class/Database.php';

$ok = false;
try {
    $db = new Database();
    $pesan = "Koneksi database berhasil.";
    $ok = true;
} catch (RuntimeException $e) {
    $pesan = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tes Koneksi Database</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="demo">
<main class="demo-box">
    <p><a href="index.php">&larr; Kembali ke aplikasi</a></p>
    <h1>Tes Koneksi Database</h1>
    <div class="flash <?= $ok ? 'flash-ok' : 'flash-err' ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </div>
    <?php if (!$ok): ?>
        <p class="note">Periksa config.php (host, username, password, db_name), pastikan MySQL/MariaDB sudah berjalan, dan database sudah dibuat dari database.sql.</p>
    <?php endif; ?>
</main>
</body>
</html>
