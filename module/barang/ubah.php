<?php
$db = new Database();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$barang = ($id !== false && $id !== null) ? $db->find('data_barang', $id) : null;

if (!$barang) {
    http_response_code(404);
    echo '<h2>Data tidak ditemukan</h2>';
    echo '<p>Barang yang akan diubah tidak tersedia.</p>';
    echo '<a href="' . BASE_URL . 'barang/index">Kembali ke daftar barang</a>';
    return;
}

$error = [];
$old = [
    'nama'       => (string) $barang['nama'],
    'kategori'   => (string) $barang['kategori'],
    'harga_jual' => (string) (int) $barang['harga_jual'],
    'harga_beli' => (string) (int) $barang['harga_beli'],
    'stok'       => (string) (int) $barang['stok'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Helper::csrfValid($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$old, $error] = Helper::validasiBarang($_POST);

        $gambarBaru = null;
        if (!$error) {
            [$gambarBaru, $errGambar] = Helper::uploadGambar($_FILES['file_gambar'] ?? [], __DIR__ . '/../../assets/img');
            if ($errGambar) {
                $error[] = $errGambar;
            }
        }

        if (!$error) {
            $data = [
                'nama'       => $old['nama'],
                'kategori'   => $old['kategori'],
                'harga_jual' => (int) $old['harga_jual'],
                'harga_beli' => (int) $old['harga_beli'],
                'stok'       => (int) $old['stok'],
            ];
            if ($gambarBaru !== null) {
                $data['gambar'] = $gambarBaru;
            }

            if ($db->update('data_barang', $id, $data)) {
                Helper::redirect(BASE_URL . 'barang/index');
            }
            $error[] = 'Data gagal disimpan. Silakan coba lagi.';
        }
    }
}

$form = new Form(BASE_URL . 'barang/ubah?id=' . (int) $barang['id_barang'], 'Simpan Perubahan');
$form->addHidden('csrf_token', Helper::csrfToken());
$form->addField('nama', 'Nama Barang', 'text', [], ['default' => $old['nama']]);
$form->addField('kategori', 'Kategori', 'select', Helper::kategori(), ['default' => $old['kategori']]);
$form->addField('harga_jual', 'Harga Jual', 'text', [], ['default' => $old['harga_jual']]);
$form->addField('harga_beli', 'Harga Beli', 'text', [], ['default' => $old['harga_beli']]);
$form->addField('stok', 'Stok', 'text', [], ['default' => $old['stok']]);
$form->addField('file_gambar', 'Ganti Gambar (opsional)', 'file');
?>
<h2>Ubah Barang</h2>

<?php if ($error): ?>
<div class="alert alert-error">
    <ul>
        <?php foreach ($error as $pesan): ?>
        <li><?= Helper::e($pesan) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if (!empty($barang['gambar'])): ?>
<p>Gambar saat ini:</p>
<img class="thumb" src="<?= BASE_URL ?>assets/img/<?= Helper::e($barang['gambar']) ?>" alt="<?= Helper::e($barang['nama']) ?>">
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>barang/index">Batal</a></p>