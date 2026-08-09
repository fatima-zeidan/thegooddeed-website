<?php
session_start();
require "inc/require_admin.php";
require "inc/csrf.php";
?>
<html lang="en">
<head>
    <title>manage Volunteers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="manage.css">
</head><body class="ds ds-body">

<?php $navPrefix = ""; require "inc/site_header_admin.php"; ?>
    

<div class="ds-admin-wrap">
  <span class="eyebrow">Admin Panel</span>
  <h1 style="font-size:2rem; margin-bottom:24px;">Manage Volunteers</h1>
  <div class="ds-table-card">
      <table>

      <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Date</th>
                    <th>Gender</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>


<?php
require "inc/avatar_v2.php";
$stmt = mysqli_prepare($con, "SELECT * FROM volunteers");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$csrfToken = csrf_token();
while($row=mysqli_fetch_assoc($result)){
    $id = (int) $row['db_id'];
    $name = htmlspecialchars($row['db_fullName']);
    $dob = htmlspecialchars($row['db_dateOfBirth']);
    $gender = htmlspecialchars(formatGender($row['db_gender']));
    echo"<tr>
                    <td>$name</td>
                    <td>$dob</td>
                    <td>$gender</td>
                    <td><i class='fa-regular fa-pen-to-square'></i></td>
                    <td><a href='deleteVolunteer.php?ID=$id&csrf_token=$csrfToken'><i class='fa-sharp fa-solid fa-trash'></i></a></td>
             </tr>";
              
        }
        ?>
         </tbody>
        </table>
  </div>
</div>

<?php $navPrefix = ""; require "inc/site_footer.php"; ?>

<script src="script.js"></script>
</body>
</html>