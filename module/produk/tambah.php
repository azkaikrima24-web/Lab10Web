
<?php
require_once __DIR__ . '/../../class/Database.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    $db = new Database();

    if ($db->insertUser($nama, $email)) {
        $pesan = "Produk berhasil ditambahkan!";
    } else {
        $pesan = "Produk gagal ditambahkan. Periksa kembali datanya.";
    }

    $db->close();
}
?>

<h2>Tambah Produk</h2>

<?php if ($pesan !== "") : ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="post">
    <label>Nama Produk</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <button type="submit">Simpan</button>
</form>

<a href="/lab10_php_oop/produk/index">Kembali</a>
