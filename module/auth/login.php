<?php
$pesan = "";
$email = "";

if (Auth::check()) {
    Helper::redirect(BASE_URL . "dashboard/index");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    if (!Helper::csrfValid($_POST["csrf_token"] ?? null)) {
        http_response_code(403);
        $pesan = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        try {
            $db = new Database();
            $user = $db->findUserByEmail($email);

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["user"] = [
                    "id"    => (int) $user["id"],
                    "nama"  => $user["nama"],
                    "email" => $user["email"],
                    "role"  => $user["role"],
                ];
                Helper::redirect(BASE_URL . "dashboard/index");
            }
            $pesan = "Email atau password tidak sesuai.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat login.";
        }
    }
}
?>
<h2>Login</h2>

<?php if ($pesan !== ""): ?>
<div class="alert alert-error"><?= Helper::e($pesan) ?></div>
<?php endif; ?>

<form method="post" action="<?= BASE_URL ?>auth/login">
    <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
    <label>Email</label>
    <input type="email" name="email" value="<?= Helper::e($email) ?>" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
<p><a href="<?= BASE_URL ?>auth/register">Belum punya akun? Registrasi</a></p>