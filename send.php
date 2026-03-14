<?php

include 'config.php';    


$name = $_POST['name'] ?? 'No Name';
$email = $_POST['email'] ?? 'No Email';
$message = $_POST['message'] ?? 'No Message';


$caption = "📩 *New Website Message*\n\n";
$caption .= "*Name:* $name\n";
$caption .= "*Email:* $email\n";
$caption .= "*Message:* $message";


if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $url = "https://api.telegram.org/bot$botToken/sendPhoto";
    $data = [
        'chat_id' => $chatId,
        'photo' => new CURLFile($_FILES['photo']['tmp_name']),
        'caption' => $caption,
        'parse_mode' => 'Markdown'
    ];
} else {
    $url = "https://api.telegram.org/bot$botToken/sendMessage";
    $data = [
        'chat_id' => $chatId,
        'text' => $caption,
        'parse_mode' => 'Markdown'
    ];
}


$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$curlError = curl_error($ch);
curl_close($ch);


header('Content-Type: application/json');

if ($curlError) {
   
    echo json_encode(["ok" => false, "error" => "Connection Error: " . $curlError]);
} else {
    
    echo $response;
}
?>