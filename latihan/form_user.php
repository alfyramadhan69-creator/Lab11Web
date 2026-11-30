<?php
require_once __DIR__ . '/../class/Form.php';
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
                    ? "Email sudah terdaftar."
                    : "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }

    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan saat menyimpan data.";
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
</head>
<body>
<h2>Form Input User (OOP)</h2>

<?php if ($pesan !== ""): ?>
<p style="color:<?= $sukses ? 'green' : 'red'; ?>"><?= e($pesan); ?></p>
<?php endif; ?>

<?php $form->displayForm(); ?>

<h3>Daftar User</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Nama</th><th>Email</th></tr>
    <?php if ($users): ?>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int)$u["id"]; ?></td>
            <td><?= e($u["nama"]); ?></td>
            <td><?= e($u["email"]); ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="3">Belum ada data</td></tr>
    <?php endif; ?>
</table>
</body>
</html>