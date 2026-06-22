

<?php
session_start();

include("../db_connect.php");

if(isset($_POST['save_profile']))
{
    $register_no = $_SESSION['register_no'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $year = $_POST['year'];
    $section = $_POST['section'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];

    $sql = "INSERT INTO student_profiles
    (register_no,name,department,year,section,phone,gender,dob,address)
    VALUES
    ('$register_no','$name','$department','$year','$section','$phone','$gender','$dob','$address')";

    if(mysqli_query($conn,$sql))
{
    header("Location: student_dashboard.php");
    exit();
}
    else
    {
        echo "Error Saving Profile!";
    }
}

?><?php
include("../db_connect.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complete Profile</title>
</head>
<body>

<h2>Complete Your Profile</h2>

<form method="POST">

    

    Name:
    <input type="text" name="name" required>
    <br><br>

    Department:
    <input type="text" name="department" required>
    <br><br>

    Year:
    <input type="number" name="year" required>
    <br><br>

    Section:
    <input type="text" name="section" required>
    <br><br>

    Phone:
    <input type="text" name="phone" required>
    <br><br>

    Gender:
    <select name="gender">
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>
    <br><br>

    DOB:
    <input type="date" name="dob" required>
    <br><br>

    Address:
    <textarea name="address"></textarea>
    <br><br>

    <input type="submit" name="save_profile" value="Save Profile">

</form>

</body>
</html>