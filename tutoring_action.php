<?php
session_start();
require "inc/csrf.php";
csrf_verify_or_die("tutoring.php");
?>
<?php
require "inc/config.php";
require "inc/validation.php";

$fullname=$_POST['txtFullName'];
$email=$_POST['txtEmail'];

if (!isValidGmail($email)) {
    header("location:tutoring.php?error=email");
    exit;
}

$phone=$_POST['txtPhone'];
$gender=$_POST['txtGender'];
$dateofbirth=$_POST['txtDateOfBirth'];
if (!isValidBirthdate($dateofbirth)) {
    header("location:tutoring.php?error=birthdate");
    exit;
}

$address=$_POST['txtAddress'];


$stmt = mysqli_prepare($con, "INSERT INTO tutoring(db_fullName,db_email,db_phone,db_gender,db_dateOfBirth,db_address) VALUES(?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "ssssss", $fullname, $email, $phone, $gender, $dateofbirth, $address);

if (mysqli_stmt_execute($stmt)) {
    header("location:tutoring.php?success=1");
} else {
    header("location:tutoring.php?error=db");
}
exit;
?>