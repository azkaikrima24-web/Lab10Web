<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$artikel = $db->getAllArtikel();
?>

<h2>Daftar Artikel</h2>

<a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>

<br><br>

<?php if (count($artikel) > 0): ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Isi</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($artikel as $index => $row): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['tag']) ?></td>
                <td><?= htmlspecialchars($row['isi']) ?></td>
                <td>
                    <a href="/lab10_php_oop/artikel/ubah?id=<?= $row['id'] ?>">
                        Ubah</a>

    |

                    <a href="/lab10_php_oop/artikel/hapus?id=<?= $row['id'] ?>"
                        onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                         Hapus</a></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php else: ?>

    <p>Belum ada artikel.</p>

<?php endif; ?>