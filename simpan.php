<?php
function e($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>Data Mahasiswa Berhasil Dikirim</h2>";

    echo "Nama Lengkap: " . e($_POST["nama"] ?? "") . "<br>";
    echo "Email: " . e($_POST["email"] ?? "") . "<br>";
    echo "Tanggal Lahir: " . e($_POST["tanggal_lahir"] ?? "") . "<br>";
    echo "Password: " . e($_POST["pass"] ?? "") . "<br>";
    echo "Jenis Kelamin: " . e($_POST["jenis_kelamin"] ?? "") . "<br>";
    echo "Agama: " . e($_POST["agama"] ?? "") . "<br>";

    echo "Hobi: ";
    if (isset($_POST["hobi"]) && is_array($_POST["hobi"])) {
        echo e(implode(", ", $_POST["hobi"]));
    } else {
        echo "Tidak ada";
    }

    echo "<br>Alamat: " . e($_POST["alamat"] ?? "") . "<br>";
} else {
    echo "Tidak ada data yang dikirim.";
}
?>