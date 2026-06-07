<?php
require_once "views/LayoutView.php";

class Auth
{
    public static function privilege(): ?string
    {
        return $_SESSION['user_privilege'] ?? null;
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool
    {
        return self::privilege() === 'admin';
    }

    public static function isEditor(): bool
    {
        return self::privilege() === 'editor';
    }

    public static function isUser(): bool
    {
        return self::privilege() === 'user';
    }

    public static function canView(): bool
    {
        return self::isLoggedIn();
    }

    public static function canEdit(): bool
    {
        return self::isAdmin() || self::isEditor();
    }

    public static function canManageUsers(): bool
    {
        return self::isAdmin();
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: index.php?view=login');
            exit;
        }
    }

    public static function requireEdit(): void
    {
        self::requireLogin();
        if (!self::canEdit()) {
            self::denyAccess();
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            self::denyAccess();
        }
    }

    public static function denyAccess(): void
    {
        echo '<p style="color:red;"><strong>Hozzáférés megtagadva.</strong> Nincs jogosultsága ehhez a művelethez.</p>';
        LayoutView::footer();
        exit;
    }
}
