<?php
$db = new Database();
$daftar = $db->get('data_barang');
?>
<h2>Data Barang</h2>
<p><a href="<?= BASE_URL ?>barang/tambah">Tambah Barang</a></p>

<table class="tabel">
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php if ($daftar): ?>
        <?php foreach ($daftar as $b): ?>
        <tr>
            <td>
                <?php if (!empty($b['gambar'])): ?>
                    <img src="<?= BASE_URL ?>assets/img/<?= Helper::e($b['gambar']) ?>" alt="<?= Helper::e($b['nama']) ?>">
                <?php else: ?>-<?php endif; ?>
            </td>
            <td><?= Helper::e($b['nama']) ?></td>
            <td><?= Helper::e($b['kategori']) ?></td>
            <td><?= Helper::formatRupiah($b['harga_jual']) ?></td>
            <td><?= Helper::formatRupiah($b['harga_beli']) ?></td>
            <td><?= (int)$b['stok'] ?></td>
            <td>
                <a href="<?= BASE_URL ?>barang/ubah?id=<?= (int)$b['id_barang'] ?>">Ubah</a>
                <form method="post" action="<?= BASE_URL ?>barang/hapus" class="inline"
                      onsubmit="return confirm('Yakin hapus data ini?');">
                    <input type="hidden" name="id" value="<?= (int)$b['id_barang'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
                    <button type="submit" class="link-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7">Belum ada data</td></tr>
    <?php endif; ?>
</table>