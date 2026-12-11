<?php
/**
 * Front controller + router (Modul bagian 8.2).
 * Semua request masuk lewat file ini (lihat .htaccess).
 */
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();
ob_start(); // memungkinkan redirect/status code setelah header.php dimuat

// ---- Helper kecil yang dipakai template dan modul ----
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

/** Ambil input POST bertipe teks (abaikan jika bukan string, mis. field[] yang dimanipulasi). */
function post_text($key)
{
    $v = $_POST[$key] ?? "";
    return is_string($v) ? trim($v) : "";
}

function url($path = "")
{
    global $config;
    return rtrim($config["base_url"], "/") . "/" . ltrim($path, "/");
}

function redirect($path)
{
    while (ob_get_level() > 0) ob_end_clean(); // buang HTML template yang sudah ter-buffer
    header("Location: " . url($path));
    exit;
}

function flash_set($message, $type = "ok")
{
    $_SESSION["flash"] = ["message" => $message, "type" => $type];
}

function flash_show()
{
    if (!empty($_SESSION["flash"])) {
        $f = $_SESSION["flash"];
        unset($_SESSION["flash"]);
        echo '<div class="flash flash-' . e($f["type"]) . '">' . e($f["message"]) . '</div>';
    }
}

// ---- Routing ----
$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Whitelist route: hanya route terdaftar yang boleh dimuat.
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",
];

$routeKey = $module . "/" . $page;
include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . e(url("artikel/index")) . '">Kembali ke Daftar Artikel</a></p>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
