<!-- template/sidebar.php -->
<nav>
<span class="nav-title">Artikel</span>
<a href="<?= e(url("artikel/index")) ?>"<?= $routeKey === "artikel/index" ? ' class="active"' : '' ?>>Daftar Artikel</a>
<a href="<?= e(url("artikel/tambah")) ?>"<?= $routeKey === "artikel/tambah" ? ' class="active"' : '' ?>>Tambah Artikel</a>

<span class="nav-title">Demo Praktikum</span>
<a href="<?= e(url("mobil.php")) ?>">Class Mobil</a>
<a href="<?= e(url("form_input.php")) ?>">Class Form</a>
<a href="<?= e(url("form_user.php")) ?>">Form + Database</a>
<a href="<?= e(url("test_koneksi.php")) ?>">Tes Koneksi</a>
</nav>
