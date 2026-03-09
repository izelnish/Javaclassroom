<?php
// Enhanced Debugging API
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json');

require_once 'cors.php';

$message = $_GET['q'] ?? $_GET['message'] ?? 'Hello';
$context = $_GET['c'] ?? 'Debug';

$apiKey = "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"; 
$url = "https://openrouter.ai/api/v1/chat/completions";

$data = [
    "model" => "google/gemini-2.0-flash-001",
    "messages" => [
        ["role" => "user", "content" => "Context: $context. User says: $message"]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// DEBUG OUTPUT
if ($curlError) {
    echo json_encode(["status" => "error", "message" => "CURL Error: $curlError"]);
} else {
    $json = json_decode($response, true);
    if (isset($json['choices'])) {
        echo json_encode(["status" => "success", "reply" => $json['choices'][0]['message']['content']]);
    } else {
        // Show the raw Error
        echo json_encode(["status" => "api_fail", "code" => $httpCode, "raw" => $json]);
    }
}
?>
