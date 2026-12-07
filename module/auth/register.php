<?php
$pesan = "";
$sukses = false;
$old = ["nama" => "", "email" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ambil = static fn($k) => is_string($_POST[$k] ?? null) ? $_POST[$k] : "";

    $nama       = trim($ambil("nama"));
    $email      = trim($ambil("email"));
    $password   = $ambil("password");
    $konfirmasi = $ambil("konfirmasi");
    $old = ["nama" => $nama, "email" => $email];

    if (!Helper::csrfValid($_POST["csrf_token"] ?? null)) {
        http_response_code(403);
        $pesan = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } elseif ($nama === "" || mb_strlen($nama) > 100
        || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif (strlen($password) > 72) {
        $pesan = "Password maksimal 72 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $sukses = true;
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $old = ["nama" => "", "email" => ""];
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $pesan = ($e->getCode() === 1062)
                ? "Email sudah terdaftar."
                : "Terjadi kesalahan pada proses registrasi.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>

<?php if ($pesan !== ""): ?>
<div class="alert <?= $sukses ? 'alert-success' : 'alert-error' ?>"><?= Helper::e($pesan) ?></div>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>auth/register">
    <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
    <label>Nama</label>
    <input type="text" name="nama" maxlength="100" value="<?= Helper::e($old["nama"]) ?>" required>
    <label>Email</label>
    <input type="email" name="email" maxlength="120" value="<?= Helper::e($old["email"]) ?>" required>
    <label>Password</label>
    <input type="password" name="password" minlength="8" required>
    <label>Konfirmasi Password</label>
    <input type="password" name="konfirmasi" minlength="8" required>
    <button type="submit">Daftar</button>
</form>
<p><a href="<?= BASE_URL ?>auth/login">Sudah punya akun? Login</a></p>