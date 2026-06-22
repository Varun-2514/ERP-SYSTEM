<?php
session_start();

include("../db_connect.php");

if(isset($_POST['login']))
{
    $register_no = $_POST['register_no'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM student_accounts
            WHERE register_no='$register_no'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

   if(mysqli_num_rows($result) > 0)
{
    $_SESSION['register_no'] = $register_no;

    $check_profile = mysqli_query(
        $conn,
        "SELECT * FROM student_profiles
         WHERE register_no='$register_no'"
    );

    if(mysqli_num_rows($check_profile) > 0)
    {
        header("Location: student_dashboard.php");
    }
    else
    {
        header("Location: complete_profile.php");
    }

    exit();
}
    else
    {
        echo "Invalid Register Number or Password!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
</head>
<body>

<h2>Student Login</h2>

<form method="POST">

    Register Number:
    <input type="text" name="register_no" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <input type="submit" name="login" value="Login">

</form>

<br>

<a href="student_register.php">
    New Student? Register Here
</a>

</body>
</html>