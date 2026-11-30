<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0 && $db->deleteBarang($id)) {
    header("Location: /lab10_php_oop/barang/index");
    exit;
} else {
    echo "<p>Data barang gagal dihapus atau tidak ditemukan.</p>";
}
?>