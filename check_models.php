<?php
header('Content-Type: application/json');

// Your Key
$apiKey = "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"; 

$url = "https://openrouter.ai/api/v1/models";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $apiKey
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(['error' => curl_error($ch)]);
} else {
    echo $response;
}

curl_close($ch);
?>
