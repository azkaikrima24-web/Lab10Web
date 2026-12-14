
<?php
ob_start();
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Mengambil URL yang diakses
$path = $_SERVER['PATH_INFO'] ?? '/artikel/index';

$segments = array_values(array_filter(
    explode('/', trim($path, '/'))
));

$module = $segments[0] ?? 'artikel';
$page = $segments[1] ?? 'index';

// Daftar route yang diizinkan
$routes = [
    'artikel' => ['index', 'tambah', 'ubah', 'hapus', 'api-demo'],
    'produk' => ['index', 'tambah', 'ubah', 'hapus'],
    'kategori' => ['index', 'tambah', 'ubah', 'hapus'],
    'barang' => ['index', 'tambah', 'ubah', 'hapus'],

    // Route autentikasi baru
    'auth' => ['register', 'login', 'logout'],
    'dashboard' => ['index'],
    'profile' => ['index'],
    'admin' => ['index']

];

// Membatasi halaman yang harus login
$protectedRoutes = [
    'dashboard/index',

    'artikel/tambah',
    'artikel/ubah',
    'artikel/hapus',

    'produk/tambah',
    'produk/ubah',
    'produk/hapus',

    'kategori/tambah',
    'kategori/ubah',
    'kategori/hapus',

    'barang/tambah',
    'barang/ubah',
    'barang/hapus',

    'profile/index'
];

$routeKey = $module . '/' . $page;

// Memeriksa route yang dilindungi
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if ($routeKey === 'admin/index') {
    Auth::requireRole('admin');
}

// Menentukan file berdasarkan whitelist
if (
    isset($routes[$module]) &&
    in_array($page, $routes[$module], true)
) {
    $file = __DIR__ . "/module/$module/$page.php";
} else {
    http_response_code(404);
    $file = null;
}

// Menampilkan template
include __DIR__ . '/template/header.php';

if ($file && file_exists($file)) {
    include $file;
} else {
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
}

include __DIR__ . '/template/footer.php';
?>
