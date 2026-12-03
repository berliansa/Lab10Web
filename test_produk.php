<?php
require_once "class/Produk.php";

$produk = new Produk("P001", "Keyboard", 150000, 10);

echo "<h2>Informasi Produk Awal</h2>";
$produk->tampilkanInfo();

$produk->ubahHarga(175000);
$produk->tambahStok(5);

echo "<h2>Informasi Produk Setelah Diubah</h2>";
$produk->tampilkanInfo();
?>