<?php
header('Content-Type: application/json');
require_once 'cors.php';
// require_once 'db.php';

// Get Data (Try JSON POST first, then fallback to Form POST, then GET)
$input = file_get_contents('php://input');
$json = !empty($input) ? json_decode($input, true) : [];

// Prioritize JSON, then POST (form-data), then GET (URL query)
$message = $json['message'] ?? $_POST['message'] ?? $_GET['message'] ?? '';
$sessionContext = $json['context'] ?? $_POST['context'] ?? $_GET['context'] ?? 'General Java';

// require_once 'db.php'; // Not needed for pure AI Chat unless logging history

// =================================================================================
// 🤖 AI CONFIGURATION
// =================================================================================
$aiProvider = "gemini"; 
$apiKey = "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"; // User's Key

if (empty($message)) {
    echo json_encode(['success' => false, 'reply' => "I'm listening... what's on your mind?"]);
    exit;
}

if (empty($apiKey) || $apiKey === "YOUR_KEY_HERE") {
    $reply = "Please paste your API Key in chat.php!";
    echo json_encode(['success' => true, 'reply' => $reply]);
    exit;
}

$apiKey = trim($apiKey); // Safety trim

// System Prompt
$systemPrompt = "You are a helpful Java Tutor. The student is learning: '$sessionContext'. " .
                "Explain concepts simply. Provide short code examples if asked. Keep answers brief.";

try {
    $reply = "";

    // --- GOOGLE GEMINI LOGIC ---
    // --- OPENROUTER LOGIC ---
    $url = 'https://openrouter.ai/api/v1/chat/completions';
    $payload = [
        "model" => "google/gemini-2.0-flash-001",
        "messages" => [
            ["role" => "system", "content" => $systemPrompt],
            ["role" => "user", "content" => $message]
        ]
    ];
    
    $response = makeApiRequest($url, $payload, "Authorization: Bearer " . $apiKey);
    $reply = $response['choices'][0]['message']['content'] ?? "OpenRouter Error: " . json_encode($response);

} catch (Exception $e) {
    $reply = "System Error: " . $e->getMessage();
}

echo json_encode(['success' => true, 'reply' => $reply]);

// Helper Function
function makeApiRequest($url, $data, $authHeader = null) {
    $ch = curl_init($url);
    $headers = ["Content-Type: application/json"];
    if ($authHeader) $headers[] = $authHeader;

    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // FIX: Disable SSL Verification for XAMPP Localhost
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    // FIX: Force IPv4 (Solves 'Connection was reset' on some Windows setups)
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    
    $result = curl_exec($ch);
    
    if (curl_errno($ch)) throw new Exception("Curl Error: " . curl_error($ch));
    
    curl_close($ch);
    return json_decode($result, true);
}
?>
