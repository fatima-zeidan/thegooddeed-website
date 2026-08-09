<?php
// Database connection settings
// Copy this file to inc/config.php and fill in real values there —
// config.php is gitignored so credentials stay out of version control.

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "if0_37835438_thegooddeed";

$con = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Outgoing email (SMTP). Many hosts block PHP's built-in mail() function,
// so verification and contact form emails send through SMTP instead.
// Leaving SMTP_ENABLED false disables email sending; signup then skips
// the verification-link requirement.
$SMTP_ENABLED  = false;
$SMTP_HOST     = "smtp.gmail.com";
$SMTP_PORT     = 587;
$SMTP_USER     = "";
$SMTP_PASS     = "";
$SMTP_FROM_NAME = "The Good Deed Organization";

// Where contact form submissions get emailed to
$CONTACT_EMAIL = "";
