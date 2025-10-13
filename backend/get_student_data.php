<?php
session_start();
include 'connect.php';

if(isset($_SESSION['student'])) {
    $reg = $_SESSION['student'];

    $stmt = $conn->prepare("SELECT register_no, name, scholarship, fee_paid FROM students WHERE register_no = ?");
    $stmt->bind_param("s", $reg);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode($row);
} else {
    echo json_encode([]);
}
?>
