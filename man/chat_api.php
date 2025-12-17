<?php
header('Content-Type: application/json');

// --- CONFIGURATION ---
// PASTE YOUR OPENAI API KEY HERE
$apiKey = 'YOUR_OPENAI_API_KEY'; 
// ---------------------

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$message = $data['message'] ?? '';

if (empty($message)) {
    echo json_encode(['success' => false, 'error' => 'No message provided']);
    exit;
}

// Check if API Key is set
if ($apiKey === 'YOUR_OPENAI_API_KEY' || empty($apiKey)) {
    // Return specific error so frontend knows to use fallback
    echo json_encode(['success' => false, 'error' => 'API_KEY_MISSING']);
    exit;
}

// OpenAI API Endpoint
$url = 'https://api.openai.com/v1/chat/completions';

// Prepare Data
$payload = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        [
            'role' => 'system', 
            'content' => 'You are MansourAI, a helpful and professional assistant for "Mansour Al-Haddar Information Technology". You answer in Arabic. You are an expert in Web Development, PHP, and AI. Be concise and friendly.'
        ],
        ['role' => 'user', 'content' => $message]
    ],
    'temperature' => 0.7
];

// Initialize cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey
]);

// Execute
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Hande Response
if ($httpCode === 200) {
    $result = json_decode($response, true);
    $reply = $result['choices'][0]['message']['content'] ?? 'Error parsing response.';
    echo json_encode(['success' => true, 'reply' => $reply]);
} else {
    echo json_encode(['success' => false, 'error' => 'API_ERROR', 'details' => $response]);
}
?>
