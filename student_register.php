<?php

include("../db_connect.php");

if(isset($_POST['register']))
{
    $register_no = $_POST['register_no'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        echo "Passwords do not match!";
    }
    else
    {
        $check = mysqli_query(
            $conn,
            "SELECT * FROM student_accounts WHERE register_no='$register_no'"
        );

        if(mysqli_num_rows($check) > 0)
        {
            echo "Register Number Already Exists!";
        }
        else
        {
            $sql = "INSERT INTO student_accounts
            (register_no,email,password)
            VALUES
            ('$register_no','$email','$password')";

            if(mysqli_query($conn,$sql))
            {
                echo "Registration Successful!";
            }
            else
            {
                echo "Error!";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration</h2>

<form method="POST">

    Register Number:
    <input type="text" name="register_no" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    Confirm Password:
    <input type="password" name="confirm_password" required>
    <br><br>

    <input type="submit" name="register" value="Register">

</form>

<br>

<a href="student_login.php">
    Already Registered? Login Here
</a>

</body>
</html>