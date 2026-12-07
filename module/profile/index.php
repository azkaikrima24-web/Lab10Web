<?php
$user = Auth::user();
?>

<h2>Profil Pengguna</h2>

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