<?php
session_start();
session_destroy();
header("Location: frontend/student_login.html");
exit();
?>
