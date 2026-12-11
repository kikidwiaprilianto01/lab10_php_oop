<?php
// module/artikel/ubah.php - Ubah artikel (Update). URL: /artikel/ubah?id=1
$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$artikel = null;
$errors  = [];

if ($id !== false && $id !== null) {
    try {
        $db = new Database();
        $artikel = $db->find("artikel", $id);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $errors[] = "Data artikel tidak dapat dimuat. Periksa koneksi database.";
    }
}

if ($artikel === null && !$errors) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    echo '<p><a href="' . e(url("artikel/index")) . '">Kembali ke Daftar Artikel</a></p>';
    return; // hentikan modul ini saja; footer tetap dimuat oleh index.php
}

$judul = $artikel["judul"] ?? "";
$isi   = $artikel["isi"] ?? "";

if ($artikel !== null && $_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = post_text("judul");
    $isi   = post_text("isi");

    if ($judul === "") {
        $errors[] = "Judul wajib diisi.";
    } elseif (mb_strlen($judul, "UTF-8") > 200) {
        $errors[] = "Judul maksimal 200 karakter.";
    }
    if ($isi === "") {
        $errors[] = "Isi wajib diisi.";
    }

    if (!$errors) {
        try {
            $db->update("artikel", $id, ["judul" => $judul, "isi" => $isi]);
            $db->close();
            flash_set("Artikel berhasil diperbarui.");
            redirect("artikel/index");
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = "Terjadi kesalahan saat menyimpan perubahan.";
        }
    }
}

$form = new Form(url("artikel/ubah?id=" . (int)$id), "Simpan Perubahan");
$form->addField("judul", "Judul");
$form->addField("isi", "Isi", "textarea");
$form->setValues(["judul" => $judul, "isi" => $isi]);
?>
<h2>Ubah Artikel</h2>

<?php if ($errors): ?>
    <div class="flash flash-err">
        <?php foreach ($errors as $msg): ?><div><?= e($msg) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($artikel !== null): ?>
    <?php $form->displayForm(); ?>
<?php endif; ?>
<p><a href="<?= e(url("artikel/index")) ?>">&larr; Kembali ke Daftar Artikel</a></p>
