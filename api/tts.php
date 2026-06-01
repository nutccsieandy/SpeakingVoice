<?php
require_once __DIR__ . '/../config.php';

$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
$text = trim($body['text'] ?? '');

if ($text === '') {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => '沒有可播放的文字。'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!defined('ELEVENLABS_API_KEY') || ELEVENLABS_API_KEY === 'YOUR_ELEVENLABS_API_KEY_HERE' || ELEVENLABS_API_KEY === '') {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => '尚未設定 ElevenLabs API Key，請修改 config.php。'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 移除格式標籤，讓朗讀更自然。
$speakText = preg_replace('/^(Conversation|Correction|Next Question):\s*/mi', '', $text);
$speakText = preg_replace('/\s+/', ' ', $speakText);
$speakText = trim($speakText);

$voiceId = ELEVENLABS_VOICE_ID;
$url = "https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}";

$payload = [
    'text' => $speakText,
    'model_id' => ELEVENLABS_MODEL_ID,
    'voice_settings' => [
        'stability' => 0.45,
        'similarity_boost' => 0.75,
        'style' => 0.2,
        'use_speaker_boost' => true
    ]
];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Accept: audio/mpeg',
        'xi-api-key: ' . ELEVENLABS_API_KEY
    ],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 40
]);

$audio = curl_exec($ch);
$error = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

if ($audio === false || $error) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'ElevenLabs API 連線失敗：' . $error], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($httpCode >= 400) {
    http_response_code($httpCode);
    header('Content-Type: application/json; charset=utf-8');
    echo $audio;
    exit;
}

header('Content-Type: ' . ($contentType ?: 'audio/mpeg'));
header('Cache-Control: no-store');
echo $audio;
