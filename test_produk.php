<?php
require_once __DIR__ . '/class/Produk.php';

// Membuat objek produk
$produk1 = new Produk("P001", "Laptop", 7500000, 10);

echo "<h2>Informasi Produk Awal</h2>";
$produk1->tampilkanInfo();

// Mengubah harga
$produk1->ubahHarga(7000000);

// Menambah stok
$produk1->tambahStok(5);

echo "<h2>Informasi Produk Setelah Diubah</h2>";
$produk1->tampilkanInfo();
?>