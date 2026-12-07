<?php
$user = Auth::user();
?>

<h2>Dashboard</h2>

<p>
    Selamat datang,
    <strong><?= htmlspecialchars($user["nama"]); ?></strong>!
</p>

<p>Berikut informasi akun kamu:</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <td>ID</td>
        <td><?= htmlspecialchars((string) $user["id"]); ?></td>
    </tr>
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

<br>

<a href="/lab10_php_oop/auth/logout">Logout</a>