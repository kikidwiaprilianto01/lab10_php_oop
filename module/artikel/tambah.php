<?php
// module/artikel/tambah.php - Tambah artikel (Create)
// Form dibangun dengan class Form, penyimpanan dilakukan class Database (prepared statement).
$errors = [];
$judul  = "";
$isi    = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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
            $db = new Database();
            $db->insert("artikel", ["judul" => $judul, "isi" => $isi]);
            $db->close();
            flash_set("Artikel berhasil ditambahkan.");
            redirect("artikel/index");
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form(url("artikel/tambah"), "Simpan");
$form->addField("judul", "Judul");
$form->addField("isi", "Isi", "textarea");
$form->setValues(["judul" => $judul, "isi" => $isi]); // input tetap tampil jika validasi gagal
?>
<h2>Tambah Artikel</h2>

<?php if ($errors): ?>
    <div class="flash flash-err">
        <?php foreach ($errors as $msg): ?><div><?= e($msg) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<?php $form->displayForm(); ?>
