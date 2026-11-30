<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    if ($nama == "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {
        if ($db->insertKategori($nama, $deskripsi)) {
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } else {
            $pesan = "Kategori gagal disimpan.";
        }
    }
}
?>

<h2>Tambah Kategori</h2>

<?php if ($pesan != ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<form method="post">
    <label>Nama Kategori</label><br>
    <input
        type="text"
        name="nama_kategori"
        required
    ><br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"></textarea><br><br>

    <button type="submit">Simpan Kategori</button>
</form>