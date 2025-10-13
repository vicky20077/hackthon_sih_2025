<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_message = $_POST['message'] ?? '';

    $flask_url = 'http://127.0.0.1:5000/ask'; // Make sure Flask runs here

    $data = json_encode(['message' => $user_message]);

    $ch = curl_init($flask_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($data)
    ]);

    $result = curl_exec($ch);

    if(curl_errno($ch)){
        $error_msg = curl_error($ch);
        echo json_encode(['reply' => "⚠️ PHP cURL Error: $error_msg"]);
        curl_close($ch);
        exit;
    }

    curl_close($ch);
    header('Content-Type: application/json');
    echo $result;
}
?>
