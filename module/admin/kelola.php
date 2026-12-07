<?php
$db = new Database();
$users = $db->getUsersWithRole();
?>
<h2>Kelola Pengguna</h2>
<p>Halaman ini hanya dapat diakses oleh role admin.</p>

<table class="tabel">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u["id"] ?></td>
        <td><?= Helper::e($u["nama"]) ?></td>
        <td><?= Helper::e($u["email"]) ?></td>
        <td><?= Helper::e($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>