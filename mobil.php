<?php
// Modul bagian 2.2 - Praktik class Mobil
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Demo Class Mobil</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="demo">
<main class="demo-box">
    <p><a href="index.php">&larr; Kembali ke aplikasi</a></p>
    <h1>Demo Class Mobil</h1>

    <h3>Mobil pertama</h3>
    <p><?php $mobilA->tampilkanInfo(); ?></p>

    <?php $mobilA->gantiWarna("Merah"); ?>
    <h3>Mobil pertama setelah ganti warna</h3>
    <p><?php $mobilA->tampilkanInfo(); ?></p>

    <h3>Mobil kedua</h3>
    <p><?php $mobilB->tampilkanInfo(); ?></p>

    <p class="note">$mobilA dan $mobilB adalah dua object berbeda. Perubahan property pada satu object tidak otomatis mengubah object lainnya.</p>
</main>
</body>
</html>
