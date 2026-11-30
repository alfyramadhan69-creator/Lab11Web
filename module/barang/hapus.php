<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    ?>
    <h2>Metode tidak diizinkan</h2>
    <p>Penghapusan data hanya dapat dilakukan lewat form (metode POST).</p>
    <a href="<?= BASE_URL ?>barang/index">Kembali ke daftar barang</a>
    <?php
    return;
}

if (!Helper::csrfValid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    ?>
    <h2>Permintaan ditolak</h2>
    <p>Token keamanan tidak valid. Hapus data lewat tombol Hapus pada daftar barang.</p>
    <a href="<?= BASE_URL ?>barang/index">Kembali ke daftar barang</a>
    <?php
    return;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    http_response_code(400);
    ?>
    <h2>ID tidak valid</h2>
    <a href="<?= BASE_URL ?>barang/index">Kembali ke daftar barang</a>
    <?php
    return;
}

$db = new Database();
$db->delete('data_barang', $id);
Helper::redirect(BASE_URL . 'barang/index');