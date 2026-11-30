<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$pesan = "";

$stmt = $db->query("SELECT * FROM kategori WHERE id = $id");
$data = $stmt->fetch_assoc();

if (!$data) {
    echo "<p>Kategori tidak ditemukan.</p>";
    return;
}

$nama = $data['nama'];
$deskripsi = $data['deskripsi'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama == "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {
        if ($db->updateKategori($id, $nama, $deskripsi)) {
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } else {
            $pesan = "Kategori gagal diperbarui.";
        }
    }
}
?>

<h2>Ubah Kategori</h2>

<?php if ($pesan != ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Nama Kategori</label><br>
    <input
        type="text"
        name="nama_kategori"
        value="<?= htmlspecialchars($nama) ?>"
        required
    ><br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"><?= htmlspecialchars($deskripsi) ?></textarea><br><br>

    <button type="submit">Simpan Perubahan</button>
</form>