<?php
require_once __DIR__ . '/../class/Database.php';

function e($nilai)
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$sukses = false;
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $aksi = $_POST["aksi"] ?? "";

        if ($aksi === "tambah") {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                try {
                    $sukses = $db->insertUser($nama, $email);
                    $pesan = $sukses ? "Data berhasil disimpan." : "Data gagal disimpan.";
                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage());
                    $pesan = ($e->getCode() === 1062)
                        ? "Data gagal disimpan: email sudah terdaftar."
                        : "Data gagal disimpan.";
                }
            }
        } elseif ($aksi === "hapus") {
            $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id === null) {
                $pesan = "ID tidak valid.";
            } else {
                $sukses = $db->deleteUser($id);
                $pesan = $sukses ? "Data berhasil dihapus." : "Data gagal dihapus.";
            }
        }
    }

    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uji Database</title>
</head>
<body>
<h2>Uji Class Database</h2>

<?php if ($pesan !== ""): ?>
<p style="color:<?= $sukses ? 'green' : 'red'; ?>"><?= e($pesan); ?></p>
<?php endif; ?>

<h3>Tambah User</h3>
<form method="post" action="">
    <input type="hidden" name="aksi" value="tambah">
    <p>Nama: <input type="text" name="nama"></p>
    <p>Email: <input type="text" name="email"></p>
    <button type="submit">Simpan</button>
</form>

<h3>Daftar User</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php if ($users): ?>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int)$u["id"]; ?></td>
            <td><?= e($u["nama"]); ?></td>
            <td><?= e($u["email"]); ?></td>
            <td>
                <form method="post" action="" onsubmit="return confirm('Yakin hapus?');">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int)$u["id"]; ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="4">Belum ada data</td></tr>
    <?php endif; ?>
</table>
</body>
</html>