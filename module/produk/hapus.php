
<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    if ($db->deleteUser($id)) {
        echo "<h2>Produk berhasil dihapus!</h2>";
    } else {
        echo "<h2>Produk gagal dihapus.</h2>";
    }
} else {
    echo "<h2>ID produk tidak valid.</h2>";
}

$db->close();
?>

<a href="/lab10_php_oop/produk/index">Kembali ke Daftar Produk</a>
