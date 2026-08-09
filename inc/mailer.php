<?php
require_once __DIR__ . "/PHPMailer/Exception.php";
require_once __DIR__ . "/PHPMailer/PHPMailer.php";
require_once __DIR__ . "/PHPMailer/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

// Builds the verification link for a given email + token.
function buildVerifyLink($email, $token) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['PHP_SELF'])), '/');
    return "$scheme://$host$dir/verify.php?email=" . urlencode($email) . "&token=" . urlencode($token);
}

// Sends an email via SMTP (see inc/config.php).
// Returns true if the mail server accepted the message, false otherwise.
// Falls back to PHP's built-in mail() if SMTP isn't configured — most
// free hosts block that function entirely, so SMTP is the reliable path.
function sendEmail($to, $subject, $body) {
    global $SMTP_ENABLED, $SMTP_HOST, $SMTP_PORT, $SMTP_USER, $SMTP_PASS, $SMTP_FROM_NAME;

    if (empty($SMTP_ENABLED)) {
        $headers = "From: no-reply@thegooddeed.org\r\n";
        return @mail($to, $subject, $body, $headers);
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = $SMTP_USER;
        $mail->Password   = $SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $SMTP_PORT;

        $mail->setFrom($SMTP_USER, $SMTP_FROM_NAME ?: "The Good Deed Organization");
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->isHTML(false);

        $mail->send();
        return true;
    } catch (PHPMailerException $e) {
        error_log("Email send failed: " . $mail->ErrorInfo);
        return false;
    }
}

function sendVerificationEmail($email, $fullName, $token) {
    $link = buildVerifyLink($email, $token);

    $subject = "Confirm your email — The Good Deed";
    $body = "Hi $fullName,\n\n"
          . "Thanks for signing up with The Good Deed! Please confirm your email address by clicking the link below:\n\n"
          . "$link\n\n"
          . "If you didn't create this account, you can ignore this email.\n\n"
          . "— The Good Deed Organization";

    return sendEmail($email, $subject, $body);
}
