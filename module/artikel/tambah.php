<?php
require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

$db = new Database();
$pesan = "";

$judul = "";
$kategori = "";
$status = "";
$tag = "";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = trim($_POST["status"] ?? "");
    $tag = trim($_POST["tag"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul == "" || $kategori == "" || $status == "" || $isi == "") {
        $pesan = "Judul, kategori, status, dan isi wajib diisi.";
    } else {
        if ($db->insertArtikel($judul, $kategori, $status, $tag, $isi)) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $pesan = "Artikel gagal disimpan.";
        }
    }
}

// Membuat object Form
$form = new Form("", "Simpan Artikel");

// Menambahkan field menggunakan class Form
$form->addField("judul", "Judul", "text", [
    "required" => true,
    "default" => $judul
]);

$form->addField("kategori", "Kategori", "select", [
    "Teknologi" => "Teknologi",
    "Pendidikan" => "Pendidikan",
    "Bisnis" => "Bisnis",
    "default" => $kategori
]);

$form->addField("status", "Status", "select", [
    "Draft" => "Draft",
    "Publikasi" => "Publikasi",
    "default" => $status
]);

$form->addField("tag", "Tag", "text", [
    "default" => $tag
]);

$form->addField("isi", "Isi Artikel", "textarea", [
    "required" => true,
    "default" => $isi
]);
?>

<h2>Tambah Artikel</h2>

<?php if ($pesan != ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<?php
$form->displayForm();
?>