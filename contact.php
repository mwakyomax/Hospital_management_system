<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'include/config.php';
if (!isset($con) || !$con) {
    die('Database connection failed: ' . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnSubmit'])) {
    $name = mysqli_real_escape_string($con, trim($_POST['txtName'] ?? ''));
    $email = mysqli_real_escape_string($con, trim($_POST['txtEmail'] ?? ''));
    $contact = mysqli_real_escape_string($con, trim($_POST['txtPhone'] ?? ''));
    $message = mysqli_real_escape_string($con, trim($_POST['txtMsg'] ?? ''));

    if ($name === '' || $email === '' || $message === '') {
        echo '<script>alert("Please fill in all required fields."); window.history.back();</script>';
        exit;
    }

    $query = "INSERT INTO contact (`name`, `email`, `contact`, `message`) VALUES ('$name', '$email', '$contact', '$message')";
    if (mysqli_query($con, $query)) {
        echo '<script>alert("Message sent successfully!"); window.location.href = "contact.html";</script>';
    } else {
        $error = mysqli_error($con);
        echo '<script>alert("Failed to send message: ' . addslashes($error) . '"); window.history.back();</script>';
    }
    exit;
}

header('Location: contact.html');
exit;
