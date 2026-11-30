
<?php
$path = $_SERVER['PATH_INFO'] ?? '/artikel/index';
$segments = explode('/', trim($path, '/'));

$module = $segments[0] ?? 'artikel';
$page = $segments[1] ?? 'index';

$routes = [
    'artikel' => ['index', 'tambah', 'ubah', 'hapus'],
    'produk' => ['index', 'tambah', 'ubah', 'hapus'],
    'kategori' => ['index', 'tambah', 'ubah', 'hapus'],
    'barang' => ['index', 'tambah', 'ubah', 'hapus']
];

if (
    isset($routes[$module]) &&
    in_array($page, $routes[$module], true)
) {
    $file = __DIR__ . "/module/$module/$page.php";
} else {
    http_response_code(404);
    $file = null;
}

include __DIR__ . '/template/header.php';

if ($file && file_exists($file)) {
    include $file;
} else {
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
}

include __DIR__ . '/template/footer.php';
?>
