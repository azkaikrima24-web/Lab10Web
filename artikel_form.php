<?php
$errors = [];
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

    if ($judul == "") {
        $errors[] = "Judul artikel wajib diisi.";
    }

    if ($kategori == "") {
        $errors[] = "Kategori wajib dipilih.";
    }

    if ($status == "") {
        $errors[] = "Status artikel wajib dipilih.";
    }

    if ($isi == "") {
        $errors[] = "Isi artikel wajib diisi.";
    }

    if (empty($errors)) {
        echo "<h2>Artikel Berhasil Dikirim!</h2>";
        echo "Judul: " . htmlspecialchars($judul) . "<br>";
        echo "Kategori: " . htmlspecialchars($kategori) . "<br>";
        echo "Status: " . htmlspecialchars($status) . "<br>";
        echo "Tag: " . htmlspecialchars($tag) . "<br>";
        echo "Isi: " . htmlspecialchars($isi) . "<br>";
        exit;
    }
}
?>

<h2>Form Artikel</h2>

<?php
if (!empty($errors)) {
    echo "<div style='color:red;'>";
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
    echo "</div>";
}
?>

<form method="post">
    <label>Judul Artikel</label><br>
    <input type="text" name="judul"
        value="<?= htmlspecialchars($judul) ?>"><br><br>

    <label>Kategori</label><br>
    <select name="kategori">
        <option value="">-- Pilih Kategori --</option>
        <option value="Teknologi" <?= $kategori == "Teknologi" ? "selected" : "" ?>>Teknologi</option>
        <option value="Pendidikan" <?= $kategori == "Pendidikan" ? "selected" : "" ?>>Pendidikan</option>
        <option value="Bisnis" <?= $kategori == "Bisnis" ? "selected" : "" ?>>Bisnis</option>
    </select><br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="">-- Pilih Status --</option>
        <option value="Draft" <?= $status == "Draft" ? "selected" : "" ?>>Draft</option>
        <option value="Publikasi" <?= $status == "Publikasi" ? "selected" : "" ?>>Publikasi</option>
    </select><br><br>

    <label>Tag</label><br>
    <input type="text" name="tag"
        value="<?= htmlspecialchars($tag) ?>"><br><br>

    <label>Isi Artikel</label><br>
    <textarea name="isi"><?= htmlspecialchars($isi) ?></textarea><br><br>

    <button type="submit">Simpan Artikel</button>
</form>