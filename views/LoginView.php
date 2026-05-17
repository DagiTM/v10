<?php

class LoginView
{
    public static function render(?string $error = null): void
    {
        $errorHtml = $error
            ? '<p style="color:red;">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>'
            : '';

        echo <<<HTML
            <h1>Bejelentkezés</h1>
            {$errorHtml}
            <form method="post" action="index.php?view=login">
                <label for="email">E-mail:</label><br>
                <input type="email" name="email" id="email" required><br><br>
                <label for="password">Jelszó:</label><br>
                <input type="password" name="password" id="password" required><br><br>
                <button type="submit" name="login">Bejelentkezés</button>
                <a href="index.php?view=register">Regisztráció</a>
            </form>
        HTML;
    }
}
