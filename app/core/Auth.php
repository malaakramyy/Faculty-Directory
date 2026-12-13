<?php
/** Administrator authentication using PHP sessions (FR-11 to FR-15). */
class Auth
{
    /** Returns true and opens a session when username/password are correct. */
    public static function login(string $username, string $password): bool
    {
        require_once __DIR__ . '/../repositories/AdminRepository.php';
        $admin = (new AdminRepository())->findByUsername($username);

        // password_verify compares the password with the stored bcrypt hash
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);              // new session id after login
            $_SESSION['admin_id']   = (int) $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['username'];
            return true;
        }
        return false;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['admin_id']);
    }

    public static function name(): string
    {
        return $_SESSION['admin_name'] ?? '';
    }
}
