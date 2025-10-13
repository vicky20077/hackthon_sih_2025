<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$users = [
    "810723243020" => "Care@1234",
    "810723243035" => "Care@1234",
    "810724114018" => "Care@1234"
];

if(isset($users[$username]) && $users[$username] === $password){
    $_SESSION['reg_no'] = $username;

    echo "<script>
        localStorage.setItem('reg_no', '".$_SESSION['reg_no']."');
        window.location.href='http://localhost/college_account_portal/frontend/student.html';
    </script>";
} else {
    echo "<script>
        alert('Invalid credentials');
        window.location.href='http://localhost/college_account_portal/frontend/student_login.html';
    </script>";
}
?>
