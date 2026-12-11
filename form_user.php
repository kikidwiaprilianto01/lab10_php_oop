<?php
// Modul bagian 6 - Integrasi class Form dan Database.
// Form menghasilkan elemen input, Database menyimpan data, pemrosesan POST dilakukan di halaman ini.
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan  = "";
$sukses = false;
$nama   = "";
$email  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = is_string($_POST["nama"] ?? null)  ? trim($_POST["nama"])  : "";
    $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db = new Database();
            $sukses = $db->insertUser($nama, $email);
            $pesan  = $sukses ? "Data berhasil disimpan." : "Data gagal disimpan.";
            if ($sukses) { $nama = $email = ""; }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            // 1062 = duplicate entry (kolom email bersifat UNIQUE)
            $pesan = ($e->getCode() === 1062)
                ? "Email sudah terdaftar."
                : "Terjadi kesalahan saat menyimpan data.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

// Daftar pengguna untuk memverifikasi hasil penyimpanan
$users = [];
try {
    $db = $db ?? new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->setValues(["nama" => $nama, "email" => $email]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Pengguna</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="demo">
<main class="demo-box">
    <p><a href="index.php">&larr; Kembali ke aplikasi</a></p>
    <h1>Form Input User (OOP)</h1>

    <?php if ($pesan !== ""): ?>
        <div class="flash <?= $sukses ? 'flash-ok' : 'flash-err' ?>">
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <h3>Data pengguna</h3>
    <?php if (!$users): ?>
        <p class="empty">Belum ada data pengguna.</p>
    <?php else: ?>
        <div class="table-wrap">
        <table class="data">
            <thead><tr><th>ID</th><th>Nama</th><th>Email</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int)$u["id"] ?></td>
                    <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
