
<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    try {
        $db = new Database();

        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);
            exit;
        }

        $judul = trim($input['judul'] ?? '');
        $kategori = trim($input['kategori'] ?? '');
        $status = trim($input['status'] ?? '');
        $tag = trim($input['tag'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $kategori === '' || $status === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul, kategori, status, dan isi wajib diisi'
            ]);
            exit;
        }

        if (!in_array($kategori, ['Teknologi', 'Pendidikan', 'Bisnis'], true)
            || !in_array($status, ['Draft', 'Publikasi'], true)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Kategori atau status tidak valid'
            ]);
            exit;
        }

        if ($db->insertArtikel($judul, $kategori, $status, $tag, $isi)) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }

    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan pada server'
        ]);
    }

    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID artikel tidak valid'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Format JSON tidak valid'
        ]);
        exit;
    }

    $judul = trim($input['judul'] ?? '');
    $kategori = trim($input['kategori'] ?? '');
    $status = trim($input['status'] ?? '');
    $tag = trim($input['tag'] ?? '');
    $isi = trim($input['isi'] ?? '');

    if (
        $judul === '' ||
        $kategori === '' ||
        $status === '' ||
        $isi === ''
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Data wajib belum lengkap'
        ]);
        exit;
    }

    if (
        !in_array($kategori, ['Teknologi', 'Pendidikan', 'Bisnis'], true) ||
        !in_array($status, ['Draft', 'Publikasi'], true)
    ) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Kategori atau status tidak valid'
        ]);
        exit;
    }

    try {
        $db = new Database();

        if (!$db->getArtikelById($id)) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);
            exit;
        }

        $berhasil = $db->updateArtikel(
            $id,
            $judul,
            $kategori,
            $status,
            $tag,
            $isi
        );

        if ($berhasil) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil diperbarui'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal memperbarui artikel'
            ]);
        }

    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan pada server'
        ]);
    }

    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID artikel tidak valid'
        ]);
        exit;
    }

    try {
        $db = new Database();

        if (!$db->getArtikelById($id)) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);
            exit;
        }

        if ($db->deleteArtikel($id)) {
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ]);
        }

    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan pada server'
        ]);
    }

    exit;
}


if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    $db = new Database();

    $data = $db->getAllArtikel();

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}