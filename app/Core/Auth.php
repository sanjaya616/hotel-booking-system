<?php

namespace app\Core;

class Auth
{
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['guest_id']);
    }

    public static function requireAuth(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: /granbell-system/public/auth/login');
            exit;
        }
    }

    public static function getCurrentGuest(): ?array
    {
        return $_SESSION['guest'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin_id']);
    }

    public static function requireAdmin(): void
    {
        if (!self::isAdmin()) {
            header('Location: /granbell-system/public/auth/login');
            exit;
        }
    }
}
