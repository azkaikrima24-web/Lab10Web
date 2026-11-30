
<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$pesan = "";

$result = $db->query("SELECT * FROM users WHERE id = $id");
$data = $result->fetch_assoc();

if (!$data) {
    echo "<h2>Data produk tidak ditemukan.</h2>";
    echo '<a href="/lab10_php_oop/produk/index">Kembali</a>';
    $db->close();
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];

    if ($db->updateUser($id, $nama, $email)) {
        $pesan = "Produk berhasil diperbarui!";
        $data['nama'] = $nama;
        $data['email'] = $email;
    } else {
        $pesan = "Produk gagal diperbarui.";
    }
}
?>

<h2>Ubah Produk</h2>

<?php if ($pesan !== "") : ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="post">
    <label>Nama Produk</label><br>
    <input type="text" name="nama"
        value="<?= htmlspecialchars($data['nama']) ?>" required>
    <br><br>

    <label>Email</label><br>
    <input type="email" name="email"
        value="<?= htmlspecialchars($data['email']) ?>" required>
    <br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<a href="/lab10_php_oop/produk/index">Kembali</a>

<?php $db->close(); ?>
