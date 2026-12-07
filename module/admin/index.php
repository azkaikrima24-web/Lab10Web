<?php
$user = Auth::user();
?>

<h2>Halaman Admin</h2>

<p>
    Selamat datang, Admin
    <strong><?= htmlspecialchars($user["nama"]); ?></strong>.
</p>

<p>Halaman ini hanya dapat diakses oleh pengguna dengan role admin.</p>

<h3>Informasi Admin</h3>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <td>Nama</td>
        <td><?= htmlspecialchars($user["nama"]); ?></td>
    </tr>
    <tr>
        <td>Email</td>
        <td><?= htmlspecialchars($user["email"]); ?></td>
    </tr>
    <tr>
        <td>Role</td>
        <td><?= htmlspecialchars($user["role"]); ?></td>
    </tr>
</table>