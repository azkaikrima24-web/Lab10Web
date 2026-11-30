
<?php
require_once __DIR__ . '/class/Form.php';
$form = new Form("simpan.php", "Simpan Data");
?>


<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("simpan.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", ["required" => true]);
$form->addField("email", "Email", "text", ["required" => true]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date");
$form->addField("pass", "Password", "password");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha",
    "default" => "Islam"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [
    "default" => "Masukkan alamat lengkap Anda"
]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Mahasiswa</title>
</head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>