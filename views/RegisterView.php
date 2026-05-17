<?php

class RegisterView
{
    public static function render(?string $error = null): void
    {
        $errorHtml = $error
            ? '<p style="color:red;">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>'
            : '';

        echo <<<HTML
            <h1>Regisztráció</h1>
            <p>Adja meg az adatait a regisztrációhoz.</p>
            {$errorHtml}
            <form method="post" action="index.php?view=register">
                <label for="name">Név:</label><br>
                <input type="text" name="name" id="name" required><br><br>
                <label for="email">E-mail:</label><br>
                <input type="email" name="email" id="email" required><br><br>
                <label for="password">Jelszó:</label><br>
                <input type="password" name="password" id="password" required><br><br>
                <label for="password2">Jelszó megerősítése:</label><br>
                <input type="password" name="password2" id="password2" required><br><br>
                <button type="submit" name="register">Regisztrálás</button>
                <a href="index.php?view=login">Már van fiókom</a>
            </form>
        HTML;
    }

    public static function renderSuccess(string $email, ?string $warning = null): void
    {
        $emailSafe   = htmlspecialchars($email,   ENT_QUOTES, 'UTF-8');
        $warningHtml = $warning
            ? '<p style="color:orange;">' . htmlspecialchars($warning, ENT_QUOTES, 'UTF-8') . '</p>'
            : '';

        echo <<<HTML
            <h1>Sikeres regisztráció!</h1>
            {$warningHtml}
            <p>A megerősítő e-mailt elküldtük a következő címre: <strong>{$emailSafe}</strong></p>
            <p>Kérjük, kattintson az e-mailben található linkre a fiók aktiválásához.</p>
            <p><a href="index.php?view=login">Bejelentkezés</a></p>
        HTML;
    }

    public static function renderVerifyOk(): void
    {
        echo <<<HTML
            <h1>Sikeres megerősítés!</h1>
            <p>A fiókját sikeresen aktiváltuk. Most már bejelentkezhet.</p>
            <p><a href="index.php?view=login">Bejelentkezés</a></p>
        HTML;
    }

    public static function renderVerifyFail(): void
    {
        echo <<<HTML
            <h1>Érvénytelen link</h1>
            <p>A megerősítő link érvénytelen vagy már felhasználásra került.</p>
            <p><a href="index.php?view=register">Regisztráció</a></p>
        HTML;
    }
}
