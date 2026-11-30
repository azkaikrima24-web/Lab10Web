
<?php
require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';

$db = new Database();
$pesan = "";

$nama = "";
$kategori = "Komputer";
$harga_jual = "";
$harga_beli = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $harga_jual = trim($_POST["harga_jual"] ?? "");
    $harga_beli = trim($_POST["harga_beli"] ?? "");
    $stok = trim($_POST["stok"] ?? "");

    if ($nama == "" || $kategori == "" || $harga_jual == "" ||
        $harga_beli == "" || $stok == "") {
        $pesan = "Semua data barang wajib diisi.";
    } else {
        $gambar = null;

        if (
            isset($_FILES["file_gambar"]) &&
            $_FILES["file_gambar"]["error"] == 0
        ) {
            $filename = str_replace(
                " ",
                "_",
                basename($_FILES["file_gambar"]["name"])
            );

            $folder = __DIR__ . "/gambar/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            if (move_uploaded_file(
                $_FILES["file_gambar"]["tmp_name"],
                $folder . $filename
            )) {
                $gambar = $filename;
            }
        }

        if ($db->insertBarang(
            $nama, $kategori, $harga_jual,
            $harga_beli, $stok, $gambar
        )) {
            header("Location: /lab10_php_oop/barang/index");
            exit;
        } else {
            $pesan = "Data barang gagal disimpan.";
        }
    }
}

$form = new Form("", "Simpan Barang");

$form->addField("nama", "Nama Barang", "text", [
    "required" => true,
    "default" => $nama
]);

$form->addField("kategori", "Kategori", "select", [
    "Komputer" => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone",
    "default" => $kategori
]);

$form->addField("harga_jual", "Harga Jual", "text", [
    "required" => true,
    "default" => $harga_jual
]);

$form->addField("harga_beli", "Harga Beli", "text", [
    "required" => true,
    "default" => $harga_beli
]);

$form->addField("stok", "Stok", "text", [
    "required" => true,
    "default" => $stok
]);

$form->addField("file_gambar", "File Gambar", "file");

?>

<h2>Tambah Barang</h2>

<?php if ($pesan != ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<?php $form->displayForm(); ?>
