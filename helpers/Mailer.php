<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class Mailer
{
    public static function sendVerification(string $toEmail, string $toName, string $token): void
    {
        $link = APP_URL . 'index.php?view=verify&token=' . urlencode($token);

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->Port       = MAIL_PORT;
        $mail->SMTPAuth   = false;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = 'Regisztráció megerősítése – Iskolai nyilvántartó';
        $mail->Body    = "
            <p>Kedves <strong>" . htmlspecialchars($toName, ENT_QUOTES, 'UTF-8') . "</strong>!</p>
            <p>Kattintson az alábbi linkre a regisztráció befejezéséhez:</p>
            <p><a href=\"{$link}\">{$link}</a></p>
            <p>Ha nem Ön regisztrált, hagyja figyelmen kívül ezt az e-mailt.</p>
        ";
        $mail->AltBody = "Regisztráció megerősítése: {$link}";

        $mail->send();
    }
}
