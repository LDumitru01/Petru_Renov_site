<?php
/**
 * Test Telegram Integration
 * Run this file in browser to test if Telegram is working
 */

require_once __DIR__ . '/config/telegram.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Test Telegram - Petru Renov</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; }
        .error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px; }
        .info { background: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; padding: 15px; border-radius: 5px; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 5px; overflow-x: auto; }
        h1 { color: #8B6A45; }
    </style>
</head>
<body>
    <h1>🧪 Test Integrare Telegram - Petru Renov</h1>
";

// Check if Telegram is enabled
echo "<h2>1. Verificare Configurare</h2>";
if (TELEGRAM_ENABLED) {
    echo "<div class='success'>✅ Telegram este ACTIVAT</div>";
} else {
    echo "<div class='error'>❌ Telegram este DEZACTIVAT. Setează TELEGRAM_ENABLED = true în config/telegram.php</div>";
}

echo "<br>";
echo "<div class='info'>";
echo "<strong>Bot Token:</strong> " . substr(TELEGRAM_BOT_TOKEN, 0, 10) . "... (primele 10 caractere)<br>";
echo "<strong>Chat ID:</strong> " . TELEGRAM_CHAT_ID . "<br>";
echo "</div>";

// Test sending a message
echo "<h2>2. Test Trimitere Mesaj</h2>";

$test_data = [
    'nume' => 'Test User',
    'email' => 'test@example.com',
    'telefon' => '+32 123 456 789',
    'serviciu' => 'Rénovation complète',
    'mesaj' => 'Acesta este un mesaj de test pentru verificarea integrării Telegram.'
];

$telegram_message = formatTelegramContactMessage($test_data);

echo "<div class='info'><strong>Mesaj care va fi trimis:</strong><br><pre>" . htmlspecialchars($telegram_message) . "</pre></div>";

echo "<br>";

if (TELEGRAM_ENABLED) {
    echo "<p>Se trimite mesajul de test...</p>";
    
    $result = sendTelegramMessage($telegram_message);
    
    if ($result) {
        echo "<div class='success'>✅ SUCCES! Mesajul a fost trimis pe Telegram. Verifică chat-ul/grupul tău!</div>";
    } else {
        echo "<div class='error'>❌ EROARE! Mesajul NU a putut fi trimis pe Telegram.</div>";
        echo "<div class='info'><strong>Verificări:</strong><ul>";
        echo "<li>BOT_TOKEN este corect?</li>";
        echo "<li>CHAT_ID este corect?</li>";
        echo "<li>Botul este adăugat în grup (dacă folosești grup)?</li>";
        echo "<li>Verifică error log-urile serverului</li>";
        echo "</ul></div>";
    }
} else {
    echo "<div class='error'>Nu se poate trimite - Telegram este dezactivat!</div>";
}

// Test manual URL
echo "<h2>3. Test Manual</h2>";
echo "<div class='info'>";
echo "<p>Poți testa manual folosind acest URL în browser:</p>";
$test_url = "https://api.telegram.org/bot" . TELEGRAM_BOT_TOKEN . "/getMe";
echo "<p><a href='" . $test_url . "' target='_blank'>Verifică Botul</a></p>";
echo "<p><small>Ar trebui să vezi {\"ok\":true,\"result\":{...}}</small></p>";
echo "</div>";

echo "<h2>4. Debug Info</h2>";
echo "<div class='info'>";
echo "<strong>PHP Version:</strong> " . phpversion() . "<br>";
echo "<strong>allow_url_fopen:</strong> " . (ini_get('allow_url_fopen') ? 'Enabled ✅' : 'Disabled ❌') . "<br>";
echo "<strong>cURL available:</strong> " . (function_exists('curl_version') ? 'Yes ✅' : 'No ❌') . "<br>";
echo "</div>";

echo "</body></html>";
