<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            Helper::redirect(BASE_URL . "auth/login");
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if ((self::user()["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>