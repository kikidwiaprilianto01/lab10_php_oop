<?php
// module/artikel/index.php - Daftar artikel (Read)
$daftar = [];
$error  = "";

try {
    $db = new Database();
    $daftar = $db->get("artikel");
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = "Data artikel tidak dapat dimuat. Periksa koneksi database dan config.php.";
}
?>
<div class="toolbar">
    <h2>Daftar Artikel</h2>
    <a class="btn" href="<?= e(url("artikel/tambah")) ?>">Tambah Artikel</a>
</div>

<?php if ($error !== ""): ?>
    <div class="flash flash-err"><?= e($error) ?></div>
<?php elseif (!$daftar): ?>
    <p class="empty">Belum ada artikel. Klik &ldquo;Tambah Artikel&rdquo; untuk membuat yang pertama.</p>
<?php else: ?>
    <div class="table-wrap">
    <table class="data">
        <thead>
            <tr><th>No</th><th>Judul</th><th>Isi</th><th>Dibuat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($daftar as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= e($row["judul"]) ?></strong></td>
                <td class="muted"><?= e(mb_strimwidth($row["isi"], 0, 100, "…", "UTF-8")) ?></td>
                <td class="muted"><?= e(date("d-m-Y H:i", strtotime($row["created_at"]))) ?></td>
                <td class="aksi">
                    <a class="btn btn-small btn-ghost" href="<?= e(url("artikel/ubah?id=" . (int)$row["id"])) ?>">Ubah</a>
                    <form method="post" action="<?= e(url("artikel/hapus")) ?>"
                          onsubmit="return confirm('Hapus artikel ini?');">
                        <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                        <button type="submit" class="btn-small btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
