<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Halaman ini hanya menerima data dari form.");
}

function e($nilai)
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, "UTF-8");
}

function tampil($nilai)
{
    if ($nilai === null || $nilai === "" || $nilai === []) return "-";
    if (is_array($nilai)) {
        return implode(", ", array_map(fn($x) => e(is_scalar($x) ? $x : ""), $nilai));
    }
    return e($nilai);
}

$data = [
    "Nama Lengkap"   => $_POST["nama"] ?? null,
    "Email"          => $_POST["email"] ?? null,
    "Password"       => isset($_POST["pass"]) && $_POST["pass"] !== "" ? "(disembunyikan)" : null,
    "Tanggal Lahir"  => $_POST["tgl_lahir"] ?? null,
    "Jenis Kelamin"  => $_POST["jenis_kelamin"] ?? null,
    "Agama"          => $_POST["agama"] ?? null,
    "Hobi"           => $_POST["hobi"] ?? null,
    "Alamat Lengkap" => $_POST["alamat"] ?? null,
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Diterima</title>
</head>
<body>
<h2>Data yang Diterima</h2>
<table border="1" cellpadding="6" cellspacing="0">
    <?php foreach ($data as $label => $nilai): ?>
    <tr>
        <td><?= e($label); ?></td>
        <td><?= tampil($nilai); ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<p><a href="form_input.php">&laquo; Kembali ke form</a></p>
</body>
</html>