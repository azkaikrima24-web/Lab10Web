
<?php
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$barang = $db->getAllBarang();
?>

<h2>Data Barang</h2>

<a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($barang) > 0): ?>
        <?php foreach ($barang as $row): ?>
            <tr>
                <td>
                    <img
                        src="/lab10_php_oop/module/barang/gambar/<?= htmlspecialchars($row['gambar']) ?>"
                        alt="<?= htmlspecialchars($row['nama']) ?>"
                        width="80"
                    >
                </td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td><?= htmlspecialchars($row['harga_jual']) ?></td>
                <td><?= htmlspecialchars($row['harga_beli']) ?></td>
                <td><?= htmlspecialchars($row['stok']) ?></td>
                <td>
                    <a href="/lab10_php_oop/barang/ubah?id=<?= $row['id_barang'] ?>">Ubah</a>
                    |
                    <a href="/lab10_php_oop/barang/hapus?id=<?= $row['id_barang'] ?>"
                       onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">Belum ada data</td>
        </tr>
    <?php endif; ?>
</table>