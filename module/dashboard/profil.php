<?php $user = Auth::user(); ?>
<h2>Profil</h2>
<table class="tabel profil">
    <tr><th>Nama</th><td><?= Helper::e($user["nama"]) ?></td></tr>
    <tr><th>Email</th><td><?= Helper::e($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= Helper::e($user["role"]) ?></td></tr>
</table>
<p><a href="<?= BASE_URL ?>dashboard/index">Kembali ke dashboard</a></p>