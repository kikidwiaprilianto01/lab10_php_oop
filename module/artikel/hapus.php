<?php
// module/artikel/hapus.php - Hapus artikel (Delete). Hanya menerima POST dari tombol Hapus di daftar artikel.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    echo "<h2>405 - Metode tidak diizinkan</h2>";
    echo '<p><a href="' . e(url("artikel/index")) . '">Kembali ke Daftar Artikel</a></p>';
    return;
}

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

if ($id === false || $id === null) {
    flash_set("ID artikel tidak valid.", "err");
    redirect("artikel/index");
}

try {
    $db = new Database();
    $db->delete("artikel", $id);
    $db->close();
    flash_set("Artikel berhasil dihapus.");
} catch (Throwable $e) {
    error_log($e->getMessage());
    flash_set("Artikel gagal dihapus.", "err");
}
redirect("artikel/index");
