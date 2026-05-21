<?php
declare(strict_types=1);

namespace Classes;

session_start();

class Auth
{
    public static function login(int $user_id, string $username): void
    {
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && isset($_SESSION['username']);
    }

    public static function logout(): void
    {
        session_destroy();
        header('Location: login.php');
        exit;
    }

    public static function getUserId(): int
    {
        return $_SESSION['user_id'] ?? 0;
    }

    public static function getUsername(): string
    {
        return $_SESSION['username'] ?? '';
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }
}
