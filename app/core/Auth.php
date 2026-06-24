<?php
class Auth {
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_name('urbacontrol_sess');
            session_start();
        }
    }
    public static function check(): bool { self::start(); return isset($_SESSION['user']); }
    public static function user(): ?array { self::start(); return $_SESSION['user'] ?? null; }
    public static function isAdmin(): bool { return (self::user()['rol'] ?? '') === 'admin'; }
    public static function login(array $user): void {
        self::start(); session_regenerate_id(true); $_SESSION['user'] = $user;
    }
    public static function logout(): void { self::start(); session_destroy(); }
    public static function require(): void {
        if (!self::check()) { header('Location: ' . APP_URL . '/'); exit; }
    }
    public static function requireAdmin(): void {
        self::require();
        if (!self::isAdmin()) { header('Location: ' . APP_URL . '/dashboard'); exit; }
    }
}
