<?php

class ProfileView
{
    public static function render(array $user, ?string $message = null, ?string $error = null): void
    {
        $name      = htmlspecialchars($user['name'],      ENT_QUOTES, 'UTF-8');
        $email     = htmlspecialchars($user['mail'],      ENT_QUOTES, 'UTF-8');
        $privilege = htmlspecialchars($user['privilege'], ENT_QUOTES, 'UTF-8');

        $messageHtml = $message
            ? '<p style="color:green;">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
            : '';
        $errorHtml = $error
            ? '<p style="color:red;">'   . htmlspecialchars($error,   ENT_QUOTES, 'UTF-8') . '</p>'
            : '';

        echo <<<HTML
            <h1>Profil</h1>
            <p>E-mail: {$email} | Szerepkör: {$privilege}</p>
            {$messageHtml}
            {$errorHtml}

            <h2>Név módosítása</h2>
            <form method="post" action="index.php?view=profile">
                <label for="name">Új név:</label><br>
                <input type="text" name="name" id="name" value="{$name}" required><br><br>
                <button type="submit" name="update-name">Mentés</button>
            </form>

            <h2>Jelszó módosítása</h2>
            <form method="post" action="index.php?view=profile">
                <label for="current_password">Jelenlegi jelszó:</label><br>
                <input type="password" name="current_password" id="current_password" required><br><br>
                <label for="password">Új jelszó:</label><br>
                <input type="password" name="password" id="password" required><br><br>
                <label for="password2">Új jelszó megerősítése:</label><br>
                <input type="password" name="password2" id="password2" required><br><br>
                <button type="submit" name="update-password">Mentés</button>
            </form>

            <br>
            <a href="index.php?view=logout">Kilépés</a>
        HTML;
    }
}
