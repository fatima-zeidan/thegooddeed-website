<?php
session_start();
require "inc/csrf.php";
csrf_verify_or_die("environment.php");
?>
<?php
require "inc/config.php";
require "inc/validation.php";

$fullname=$_POST['txtFullName'];
$email=$_POST['txtEmail'];

if (!isValidGmail($email)) {
    header("location:environment.php?error=email");
    exit;
}

$phone=$_POST['txtPhone'];
$gender=$_POST['txtGender'];
$dateofbirth=$_POST['txtDateOfBirth'];
if (!isValidBirthdate($dateofbirth)) {
    header("location:environment.php?error=birthdate");
    exit;
}

$address=$_POST['txtAddress'];


$stmt = mysqli_prepare($con, "INSERT INTO environment(db_fullName,db_email,db_phone,db_gender,db_dateOfBirth,db_address) VALUES(?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "ssssss", $fullname, $email, $phone, $gender, $dateofbirth, $address);

if (mysqli_stmt_execute($stmt)) {
    header("location:environment.php?success=1");
} else {
    header("location:environment.php?error=db");
}
exit;
?>