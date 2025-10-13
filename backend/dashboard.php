<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: student_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="refresh" content="0;URL='http://127.0.0.1:5000/'" />
</head>
<body>
<p>Redirecting to Flask dashboard...</p>
</body>
</html>
