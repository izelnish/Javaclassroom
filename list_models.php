<?php
// List Available Gemini Models
error_reporting(E_ALL);
ini_set('display_errors', 1);

$apiKey = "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"; 
$url = "https://openrouter.ai/api/v1/models";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $apiKey
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "CURL Error: $error";
} else {
    $json = json_decode($response, true);
    if (isset($json['data'])) {
        echo "<h1>Available Models:</h1><ul>";
        foreach ($json['data'] as $m) {
            echo "<li><strong>" . $m['id'] . "</strong><br>Display: " . ($m['name'] ?? $m['id']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<h1>Error Fetching Models:</h1>";
        echo "<pre>"; print_r($json); echo "</pre>";
    }
}
?>
