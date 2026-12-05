<?php
session_start();

// Folder paths
$uploadDir = "../uploads/";
$noticeFile = "../uploads/notices.csv";
$studentFile = "../uploads/student.csv";

// Ensure upload directory exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// -------------- FILE UPLOAD HANDLING --------------
if (isset($_FILES['file']) && $_FILES['file']['name'] != "") {
    $fileName = $_FILES['file']['name'];
    $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);

    // Force overwrite to "student.csv" if it's a CSV file
    if (strtolower($fileExt) === "csv") {
        $targetFile = $studentFile;
    } else {
        $targetFile = $uploadDir . basename($fileName);
    }

    // Move uploaded file and overwrite existing one
    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
        echo "<script>alert('✅ File uploaded and overwritten successfully.');</script>";
    } else {
        echo "<script>alert('❌ Error uploading file.');</script>";
    }
}

// -------------- NOTICE POST HANDLING --------------
$noticeText = $_POST['notice'] ?? '';
$regnos = $_POST['regnos'] ?? ''; // comma-separated list or blank

if ($noticeText != "") {
    // If no RegNo entered, make it PUBLIC
    $targets = trim($regnos) === "" ? "PUBLIC" : $regnos;

    // Store only the latest notice (overwrite previous)
    $line = "\"$targets\",\"$noticeText\"\n";
    file_put_contents($noticeFile, $line, LOCK_EX);

    echo "<script>alert('📢 Notice posted successfully.');</script>";
}

// Redirect back to homepage
echo "<script>window.location.href='../frontend/homepage.html';</script>";
exit();
?>
