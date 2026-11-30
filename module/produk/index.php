
<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$produk = $db->query("SELECT id, nama, email FROM users");
?>

<h2>Daftar Produk</h2>

<a href="/lab10_php_oop/produk/tambah">Tambah Produk</a>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = $produk->fetch_assoc()) : ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td>
            <a href="/lab10_php_oop/produk/ubah?id=<?= $row['id'] ?>">Ubah</a>
            |
            <a href="/lab10_php_oop/produk/hapus?id=<?= $row['id'] ?>"
               onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php $db->close(); ?>
