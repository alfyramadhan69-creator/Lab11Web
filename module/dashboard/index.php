<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= Helper::e($user["nama"]) ?>.</p>
<p>Email: <?= Helper::e($user["email"]) ?></p>
<p>Role: <?= Helper::e($user["role"]) ?></p>

<form method="post" action="<?= BASE_URL ?>auth/logout" class="inline">
    <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
    <button type="submit">Logout</button>
</form>