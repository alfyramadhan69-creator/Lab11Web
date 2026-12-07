<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Helper::csrfValid($_POST["csrf_token"] ?? null)) {
        http_response_code(403);
        echo "<h2>Permintaan ditolak</h2>";
        echo "<p>Token keamanan tidak valid. Logout lewat tombol Logout.</p>";
        return;
    }

    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), "",
            time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    Helper::redirect(BASE_URL . "auth/login");
}

// akses lewat URL (GET) tidak langsung logout
if (!Auth::check()) {
    Helper::redirect(BASE_URL . "auth/login");
}
?>
<h2>Logout</h2>
<p>Yakin ingin keluar?</p>
<form method="post" action="<?= BASE_URL ?>auth/logout" class="inline">
    <input type="hidden" name="csrf_token" value="<?= Helper::e(Helper::csrfToken()) ?>">
    <button type="submit">Ya, Logout</button>
</form>
<p><a href="<?= BASE_URL ?>dashboard/index">Batal</a></p>