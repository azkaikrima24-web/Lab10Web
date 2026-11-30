<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "ID artikel tidak valid.";
    exit;
}

$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo "Artikel tidak ditemukan.";
    exit;
}

if ($db->deleteArtikel($id)) {
    header("Location: /lab10_php_oop/artikel/index");
    exit;
} else {
    echo "Artikel gagal dihapus.";
}
?>