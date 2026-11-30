<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $db->deleteKategori($id);
}

header("Location: /lab10_php_oop/kategori/index");
exit;
?>