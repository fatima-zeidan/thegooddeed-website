<?php
session_start();
require "inc/csrf.php";
csrf_verify_or_die("contact.php");
?>
<?php
require "inc/config.php";
require "inc/validation.php";
require "inc/mailer.php";

$fullname=$_POST['txtFullName'];
$email=$_POST['txtEmail'];

if (!isValidGmail($email)) {
    header("location:contact.php?error=email");
    exit;
}

$message=$_POST['txtMessage'];


$sql="INSERT INTO contact(db_fullName,db_email,db_message) VALUES(?,?,?)";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "sss", $fullname, $email, $message);

if (mysqli_stmt_execute($stmt)) {
    // Notify the organization's inbox. Requires SMTP to be configured in
    // inc/config.php — most hosts (including InfinityFree's free plan)
    // block PHP's plain mail() function entirely. The message is still
    // safely stored in the database either way.
    $to = $CONTACT_EMAIL;
    $subject = "New contact form message from " . $fullname;
    $body = "You have a new message from the website contact form.\n\n"
          . "Name: " . $fullname . "\n"
          . "Email: " . $email . "\n\n"
          . "Message:\n" . $message;
    sendEmail($to, $subject, $body);

    header("location:contact.php?success=1");
} else {
    header("location:contact.php?error=db");
}
exit;
?>