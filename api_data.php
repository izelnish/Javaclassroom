<?php
// Production Chat API (Valid & Tested)
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'cors.php';
// require_once 'db.php';

// Get Input (GET or JSON)
$json = json_decode(file_get_contents('php://input'), true);
$message = $json['message'] ?? $json['q'] ?? $_GET['message'] ?? $_GET['q'] ?? '';
$context = $json['context'] ?? $json['c'] ?? $_GET['context'] ?? $_GET['c'] ?? 'General Java';

if (empty($message)) {
    echo json_encode(['success' => false, 'reply' => "I'm listening..."]);
    exit;
}

// 🤖 CONFIG
$apiKey = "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"; 
// Using OpenRouter API
$url = "https://openrouter.ai/api/v1/chat/completions";

$systemPrompt = "You are a helpful Java Tutor. Context: $context. Keep answers short and simple.";

$data = [
    "model" => "google/gemini-2.0-flash-001", // Mapping to a flash model on OpenRouter
    "messages" => [
        ["role" => "system", "content" => $systemPrompt],
        ["role" => "user", "content" => $message]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey,
    "HTTP-Referer: https://github.com/izelnish/java-virtualclassroom", // Optional
    "X-Title: Java Virtual Classroom" // Optional
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$result = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$jsonResponse = json_decode($result, true);

if (isset($jsonResponse['choices'])) {
    $reply = $jsonResponse['choices'][0]['message']['content'];
    echo json_encode(['success' => true, 'reply' => $reply]);
} else {
    // If error, show a generic message but LOG it internally if possible
    // For now, we will show the error strictly for debugging if the user asks
    $err = $jsonResponse['error']['message'] ?? "Unknown API Error";
    echo json_encode(['success' => false, 'reply' => "AI Error ($httpCode): $err"]);
}
?>
