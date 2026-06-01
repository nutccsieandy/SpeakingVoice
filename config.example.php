<?php
// 請複製本檔為 config.php，並填入自己的 API Key。
// 注意：不要把 config.php 上傳到公開 GitHub。

define('GROQ_API_KEY', 'YOUR_GROQ_API_KEY_HERE');
define('ELEVENLABS_API_KEY', 'YOUR_ELEVENLABS_API_KEY_HERE');

// Groq 模型可依帳號可用模型調整。
define('GROQ_MODEL', 'llama-3.3-70b-versatile');

// ElevenLabs Voice ID：預設使用 Rachel。你可到 ElevenLabs Voice Library 複製其他 Voice ID。
define('ELEVENLABS_VOICE_ID', '21m00Tcm4TlvDq8ikWAM');
define('ELEVENLABS_MODEL_ID', 'eleven_multilingual_v2');
