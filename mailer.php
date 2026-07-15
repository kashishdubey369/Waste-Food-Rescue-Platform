<?php
require_once __DIR__ . "/mail_config.php";
require_once __DIR__ . "/PHPMailer/src/Exception.php";
require_once __DIR__ . "/PHPMailer/src/PHPMailer.php";
require_once __DIR__ . "/PHPMailer/src/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Sends real email via SMTP (currently configured for Mailtrap) once
 * mail_config.php is filled in. Until then (or if sending fails for any
 * reason — wrong password, no internet, etc.) it logs the email to
 * email_log.txt instead of breaking the page, so the app keeps working
 * either way.
 */
function send_app_email(string $to, string $subject, string $body): bool {

    $logResult = function (bool $sent, string $note = '') use ($to, $subject, $body) {
        $logLine = "[" . date('Y-m-d H:i:s') . "] To: $to | Subject: $subject | Sent: " . ($sent ? 'yes' : 'no') . " $note\n"
                 . "----\n$body\n----\n\n";
        @file_put_contents(__DIR__ . "/email_log.txt", $logLine, FILE_APPEND);
    };

    if (!SMTP_CONFIGURED) {
        $logResult(false, '(mail_config.php not filled in yet — see instructions inside that file)');
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to);

        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->isHTML(false);

        $mail->send();
        $logResult(true);
        return true;

    } catch (PHPMailerException $e) {
        $logResult(false, '(PHPMailer error: ' . $mail->ErrorInfo . ')');
        return false;
    }
}
?>
