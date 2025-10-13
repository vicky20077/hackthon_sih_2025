<?php
header("Content-Type: text/plain");

// File path
$noticeFile = "../uploads/notices.csv";

// Get the logged-in student's RegNo from frontend
$regno = isset($_GET['regno']) ? strtoupper(trim($_GET['regno'])) : '';

if (!file_exists($noticeFile)) {
    echo "No notices available.";
    exit();
}

$lines = file($noticeFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$visibleNotices = [];

foreach ($lines as $line) {
    $parts = str_getcsv($line);
    if (count($parts) < 2) continue;

    $target = strtoupper(trim($parts[0])); // notice target
    $message = trim($parts[1]);           // notice message

    // PUBLIC notice
    if ($target === "PUBLIC") {
        $visibleNotices[] = $message;
        continue;
    }

    // Targeted notice: remove quotes, split by comma or space
    $target = str_replace(['"',"'"], '', $target);
    $targetList = preg_split('/[\s,]+/', $target);
    $targetList = array_map('strtoupper', array_map('trim', $targetList));

    // If student's RegNo matches, add notice
    if (in_array($regno, $targetList, true)) {
        $visibleNotices[] = $message;
    }
}

// Output
if (empty($visibleNotices)) {
    echo "No notices for your account.";
} else {
    echo implode("\n\n", $visibleNotices);
}
?>
