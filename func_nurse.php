<?php
session_start();
include('func.php'); // or include your database connection
$con = mysqli_connect("localhost","root","","cbe_hms_db");

if(isset($_POST['nursesub'])) {
    $email = mysqli_real_escape_string($con, $_POST['nurse_email']);
    $password = $_POST['nurse_password'];
    
    $query = "SELECT * FROM nurses WHERE email='$email'";
    $result = mysqli_query($con, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if($password == $row['password']) { // Use password_verify() if hashed
            $_SESSION['nurse_id'] = $row['id'];
            $_SESSION['nurse_name'] = $row['nurse_name'];
            $_SESSION['nurse_email'] = $row['email'];
            header("Location: nurse-panel.php");
            exit();
        } else {
            echo "<script>alert('Invalid password'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Nurse not found'); window.location='index.php';</script>";
    }
}
?>