<?php
session_start();

$valid_username = "admin.care";
$valid_password = "admin123";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? '';
    $password = $_POST["password"] ?? '';

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION["staff_user"] = $username;
        header("Location: http://localhost/college_account_portal/frontend/homepage.html");
        exit();
    } else {
         echo "<script>alert('Invalid username or password'); window.location.href='../frontend/student_login.html';</script>";
        exit();
    }
}
?>

