<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    // Menguji INSERT
    $nama = "Mahasiswa Praktikum";
    $email = "mahasiswa" . time() . "@gmail.com";

    if ($db->insertUser($nama, $email)) {
        echo "Data berhasil ditambahkan.<br>";
    } else {
        echo "Data gagal ditambahkan.<br>";
    }

    // Menguji READ
    echo "<h3>Daftar Data User</h3>";

    $users = $db->getAllUsers();

    foreach ($users as $user) {
        echo "ID: " . htmlspecialchars($user["id"]) . "<br>";
        echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($user["email"]) . "<br><hr>";
    }

    // Menguji DELETE
    if ($db->deleteUser(2)) {
        echo "<br>Data dengan ID 2 berhasil dihapus.";
    } else {
        echo "<br>Data dengan ID 2 gagal dihapus.";
    }

} catch (Throwable $e) {
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
}
?>