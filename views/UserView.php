<?php

class UserView
{
    public static function list(array $users): void
    {
        echo <<<HTML
            <h1>Felhasználók</h1>
            <table border="1" cellpadding="5">
                <tr>
                    <th>ID</th>
                    <th>Név</th>
                    <th>E-mail</th>
                    <th>Szerepkör</th>
                    <th>Megerősítve</th>
                    <th>Műveletek</th>
                </tr>
        HTML;

        foreach ($users as $u) {
            $id         = $u['id'];
            $name       = htmlspecialchars($u['name'],      ENT_QUOTES, 'UTF-8');
            $mail       = htmlspecialchars($u['mail'],      ENT_QUOTES, 'UTF-8');
            $privilege  = htmlspecialchars($u['privilege'], ENT_QUOTES, 'UTF-8');
            $verified   = $u['verified'] ? 'Igen' : 'Nem';
            $isSelf     = ($id === ($_SESSION['user_id'] ?? null));
            $deleteLink = $isSelf
                ? '<em>(saját fiók)</em>'
                : "<a href=\"index.php?view=users&delete={$id}\" onclick=\"return confirm('Biztosan törlöd?')\">Törlés</a>";

            echo <<<HTML
                <tr>
                    <td>{$id}</td>
                    <td>{$name}</td>
                    <td>{$mail}</td>
                    <td>{$privilege}</td>
                    <td>{$verified}</td>
                    <td>
                        <a href="index.php?view=edit-user&id={$id}">Szerkesztés</a> |
                        {$deleteLink}
                    </td>
                </tr>
            HTML;
        }

        echo "</table>";
    }

    public static function editForm(array $user): void
    {
        $id        = $user['id'];
        $name      = htmlspecialchars($user['name'],      ENT_QUOTES, 'UTF-8');
        $mail      = htmlspecialchars($user['mail'],      ENT_QUOTES, 'UTF-8');
        $privilege = $user['privilege'];

        $opts = '';
        foreach (['admin', 'editor', 'user'] as $p) {
            $sel   = ($p === $privilege) ? ' selected' : '';
            $opts .= "<option value=\"{$p}\"{$sel}>{$p}</option>";
        }

        echo <<<HTML
            <h1>Felhasználó szerkesztése</h1>
            <p>E-mail: {$mail}</p>
            <form method="post" action="index.php?view=edit-user">
                <input type="hidden" name="id" value="{$id}">
                <label>Név:</label><br>
                <input type="text" name="name" value="{$name}" required><br><br>
                <label>Szerepkör:</label><br>
                <select name="privilege">{$opts}</select><br><br>
                <button type="submit" name="update-user">Mentés</button>
                <a href="index.php?view=users">Mégse</a>
            </form>
        HTML;
    }
}
