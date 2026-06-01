# SpeakWise AI Voice Coach

一套簡易的一頁式 AI 英文口說練習系統。

## 功能

- 瀏覽器語音輸入 Web Speech API
- Groq API 產生英文教練對話
- ElevenLabs API 產生自然 AI 語音
- 支援不同練習情境
- 不需要資料庫、不需要登入

## 安裝方式

1. 將專案放入 XAMPP / Laragon / Apache PHP 環境。
2. 開啟 `config.php`。
3. 填入：

```php
define('GROQ_API_KEY', '你的 Groq API Key');
define('ELEVENLABS_API_KEY', '你的 ElevenLabs API Key');
```

4. 瀏覽器開啟：

```text
http://localhost/SpeakWiseAI_ElevenLabs/
```

## 建議環境

- PHP 8+
- Chrome 瀏覽器
- Apache / XAMPP / Laragon
- 需要網路連線

## Voice ID

預設 Voice ID：

```text
21m00Tcm4TlvDq8ikWAM
```

這是 ElevenLabs 常見範例聲音。你可以到 ElevenLabs Voice Library 複製其他 Voice ID，然後修改：

```php
define('ELEVENLABS_VOICE_ID', '你的 Voice ID');
```

## 系統流程

```text
學生說英文
↓
Web Speech API 語音轉文字
↓
Groq 產生英文教練回覆
↓
ElevenLabs 文字轉自然語音
↓
前端播放 MP3
```

## 注意事項

- `config.php` 不要上傳到公開 GitHub。
- 如果 ElevenLabs Key 沒設定，系統會自動退回瀏覽器內建朗讀，但聲音會比較機械。
- 如果語音辨識沒有反應，請確認瀏覽器麥克風權限。
