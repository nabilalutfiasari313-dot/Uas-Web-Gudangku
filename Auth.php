<?php
class Auth
{
    public static function login(Database $db, string $username, string $password): bool
    {
        $u = $db->one('SELECT * FROM users WHERE username = ?', [$username]);
        if (!$u || !password_verify($password, $u['password'])) return false;
        session_regenerate_id(true);
        $_SESSION['user'] = ['nama' => $u['nama'], 'username' => $u['username'], 'role' => $u['role']];
        return true;
    }
    public static function check(): bool { return isset($_SESSION['user']['username']); }
    public static function isAdmin(): bool { return ($_SESSION['user']['role'] ?? '') === 'admin'; }
}
