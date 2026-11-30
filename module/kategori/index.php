<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$kategori = $db->getAllKategori();
?>

<h2>Daftar Kategori</h2>

<a href="/lab10_php_oop/kategori/tambah">
    Tambah Kategori
</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($kategori) > 0): ?>
        <?php $no = 1; ?>
        <?php foreach ($kategori as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                <td>
                    <a href="/lab10_php_oop/kategori/ubah?id=<?= $row['id'] ?>">
                    Ubah
                    </a>
    |
                    <a href="/lab10_php_oop/kategori/hapus?id=<?= $row['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus kategori?')">
                    Hapus
                    </a>
</td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Belum ada kategori.</td>
        </tr>
    <?php endif; ?>
</table>