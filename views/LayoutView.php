<?php

class LayoutView
{
    public static function head($title = "Iskolai nyilvántartó rendszer")
    {
        echo <<<HTML
        <!DOCTYPE html>
        <html lang="hu">
        <head>
            <meta charset="UTF-8">
            <title>{$title}</title>
            <style>
                nav { display: flex; align-items: center; gap: 8px; }
                .nav-left  { display: flex; gap: 8px; flex: 1; }
                .nav-right { display: flex; gap: 8px; white-space: nowrap; }
            </style>
        </head>
        <body>
        HTML;
    }

    public static function menu()
    {
        $privilege = $_SESSION['user_privilege'] ?? null;
        $loggedIn  = isset($_SESSION['user_id']);

        $leftLinks = '<a href="index.php?view=home">Kezdőlap</a>';

        if ($loggedIn) {
            $leftLinks .= ' | <a href="index.php?view=subjects">Tantárgyak</a>';
            $leftLinks .= ' | <a href="index.php?view=classes">Osztályok</a>';
            $leftLinks .= ' | <a href="index.php?view=students">Tanulók</a>';
            $leftLinks .= ' | <a href="index.php?view=marks">Osztályzatok</a>';
            $leftLinks .= ' | <a href="index.php?view=lists">Listák</a>';
        }

        if ($privilege === 'admin' || $privilege === 'editor') {
            $leftLinks .= ' | <a href="index.php?view=maintenance">Karbantartás</a>';
        }

        if ($privilege === 'admin') {
            $leftLinks .= ' | <a href="index.php?view=users">Felhasználók</a>';
        }

        if ($loggedIn) {
            $name      = htmlspecialchars($_SESSION['user_name'],      ENT_QUOTES, 'UTF-8');
            $priv      = htmlspecialchars($_SESSION['user_privilege'], ENT_QUOTES, 'UTF-8');
            $rightLinks = <<<HTML
                <a href="index.php?view=profile">{$name} ({$priv})</a> |
                <a href="index.php?view=logout">Kilépés</a>
            HTML;
        } else {
            $rightLinks = <<<HTML
                <a href="index.php?view=register">Regisztráció</a> |
                <a href="index.php?view=login">Bejelentkezés</a>
            HTML;
        }

        echo <<<HTML
        <nav>
            <div class="nav-left">{$leftLinks}</div>
            <div class="nav-right">{$rightLinks}</div>
        </nav>
        <hr>
        HTML;
    }

    public static function footer()
    {
        echo <<<HTML
        <hr>
        <footer>
            <p>Horváth Marcell & Gerő Dávid v10 &copy; 2026</p>
        </footer>
        </body>
        </html>
        HTML;
    }
}
