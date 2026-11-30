<?php
$db = new Database();
$error = [];
$old = [
    'nama'       => '',
    'kategori'   => 'Komputer',
    'harga_jual' => '',
    'harga_beli' => '',
    'stok'       => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Helper::csrfValid($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$old, $error] = Helper::validasiBarang($_POST);

        $gambar = null;
        if (!$error) {
            [$gambar, $errGambar] = Helper::uploadGambar($_FILES['file_gambar'] ?? [], __DIR__ . '/../../assets/img');
            if ($errGambar) {
                $error[] = $errGambar;
            }
        }

        if (!$error) {
            $ok = $db->insert('data_barang', [
                'nama'       => $old['nama'],
                'kategori'   => $old['kategori'],
                'harga_jual' => (int) $old['harga_jual'],
                'harga_beli' => (int) $old['harga_beli'],
                'stok'       => (int) $old['stok'],
                'gambar'     => $gambar,
            ]);
            if ($ok) {
                Helper::redirect(BASE_URL . 'barang/index');
            }
            $error[] = 'Data gagal disimpan. Silakan coba lagi.';
        }
    }
}

$form = new Form(BASE_URL . 'barang/tambah', 'Simpan');
$form->addHidden('csrf_token', Helper::csrfToken());
$form->addField('nama', 'Nama Barang', 'text', [], ['default' => $old['nama']]);
$form->addField('kategori', 'Kategori', 'select', Helper::kategori(), ['default' => $old['kategori']]);
$form->addField('harga_jual', 'Harga Jual', 'text', [], ['default' => $old['harga_jual']]);
$form->addField('harga_beli', 'Harga Beli', 'text', [], ['default' => $old['harga_beli']]);
$form->addField('stok', 'Stok', 'text', [], ['default' => $old['stok']]);
$form->addField('file_gambar', 'File Gambar', 'file');
?>
<h2>Tambah Barang</h2>

<?php if ($error): ?>
<div class="alert alert-error">
    <ul>
        <?php foreach ($error as $pesan): ?>
        <li><?= Helper::e($pesan) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>barang/index">Batal</a></p>