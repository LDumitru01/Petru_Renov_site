<?php
/**
 * Telegram Bot Configuration
 * Petru Renov - Configuration for sending contact form messages to Telegram
 */

// Telegram Bot Configuration
// To get these values:
// 1. Create a bot using @BotFather on Telegram
// 2. Get your BOT_TOKEN from BotFather
// 3. Get your CHAT_ID by messaging your bot and visiting:
//    https://api.telegram.org/bot<YOUR_BOT_TOKEN>/getUpdates

define('TELEGRAM_BOT_TOKEN', '8143047641:AAEAWwcPFuirA5uRfSFNrI7HB_v62OkGS14');
define('TELEGRAM_CHAT_ID', '-5201640002');
define('TELEGRAM_ENABLED', true); // Set to true when you configure your bot

/**
 * Send message to Telegram
 * 
 * @param string $message The message to send
 * @return bool Success status
 */
function sendTelegramMessage($message) {
    if (!TELEGRAM_ENABLED) {
        error_log("Telegram is disabled. Enable it in config/telegram.php");
        return false;
    }
    
    if (TELEGRAM_BOT_TOKEN === 'YOUR_BOT_TOKEN_HERE' || TELEGRAM_CHAT_ID === 'YOUR_CHAT_ID_HERE') {
        error_log("Telegram not configured. Please set BOT_TOKEN and CHAT_ID in config/telegram.php");
        return false;
    }
    
    $url = "https://api.telegram.org/bot" . TELEGRAM_BOT_TOKEN . "/sendMessage";
    
    $data = [
        'chat_id' => TELEGRAM_CHAT_ID,
        'text' => $message,
        'parse_mode' => 'HTML'
    ];
    
    // Try cURL first (more reliable)
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            error_log("Telegram cURL error: " . curl_error($ch));
            curl_close($ch);
            return false;
        }
        
        curl_close($ch);
        
        if ($httpCode !== 200) {
            error_log("Telegram HTTP error code: " . $httpCode);
            error_log("Telegram response: " . $result);
            return false;
        }
        
        $response = json_decode($result, true);
        if (isset($response['ok']) && $response['ok'] === true) {
            error_log("Telegram message sent successfully via cURL");
            return true;
        } else {
            error_log("Telegram API error: " . ($response['description'] ?? 'Unknown error'));
            return false;
        }
    }
    
    // Fallback to file_get_contents
    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data),
            'ignore_errors' => true
        ]
    ];
    
    $context  = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);
    
    if ($result === FALSE) {
        error_log("Failed to send Telegram message via file_get_contents");
        return false;
    }
    
    $response = json_decode($result, true);
    if (isset($response['ok']) && $response['ok'] === true) {
        error_log("Telegram message sent successfully via file_get_contents");
        return true;
    } else {
        error_log("Telegram API error: " . ($response['description'] ?? 'Unknown error'));
        error_log("Full response: " . $result);
        return false;
    }
}

/**
 * Format contact form data for Telegram message
 * 
 * @param array $data Contact form data
 * @return string Formatted HTML message
 */
function formatTelegramContactMessage($data) {
    $message = "🔔 <b>Mesaj Nou de Contact - Petru Renov</b>\n\n";
    $message .= "👤 <b>Nume:</b> " . htmlspecialchars($data['nume']) . "\n";
    $message .= "📧 <b>Email:</b> " . htmlspecialchars($data['email']) . "\n";
    
    if (!empty($data['telefon'])) {
        $message .= "📱 <b>Telefon:</b> " . htmlspecialchars($data['telefon']) . "\n";
    }
    
    if (!empty($data['serviciu'])) {
        $message .= "🔧 <b>Serviciu:</b> " . htmlspecialchars($data['serviciu']) . "\n";
    }
    
    $message .= "\n💬 <b>Mesaj:</b>\n" . htmlspecialchars($data['mesaj']) . "\n";
    $message .= "\n⏰ <b>Data:</b> " . date('d/m/Y H:i:s');
    
    return $message;
}
