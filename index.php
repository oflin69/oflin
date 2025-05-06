<?php
/**
 * Telegram Bot for stock symbols in Persian (PHP)
 */

// Replace with your bot token
$token = '6516225902:AAFY-U-8YhegvVWZy23YtFgGYoU6tr7Iivs';
$api_url = "https://api.telegram.org/bot$token/";

// Read incoming update from Telegram
$update = json_decode(file_get_contents('php://input'), true);

// Function to send message via Telegram API
function sendMessage($chat_id, $text, $reply_markup = null) {
    global $api_url;
    $url = $api_url . "sendMessage";
    $post_fields = [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    if ($reply_markup) {
        // Encode reply_markup as JSON (keep Unicode)
        $post_fields['reply_markup'] = json_encode($reply_markup, JSON_UNESCAPED_UNICODE);
    }
    // Use cURL to send the message
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

// Function to handle regular text messages (commands or symbol search)
function handleUserInput($chat_id, $text) {
    // Trim whitespace and parse
    $text = trim($text);
    switch ($text) {
        case '/start':
            // Welcome message and main menu
            $welcome = "سلام! به ربات بورس (فراشاخص) خوش آمدید.";
            $welcome .= "\nاز منوی زیر می‌توانید گزینه مورد نظر خود را انتخاب کنید.";
            // Inline keyboard with Farashakhes site and support
            $keyboard = [
                'inline_keyboard' => [
                    [
                        ['text' => 'وبسایت فراشاخص', 'url' => 'https://www.farashakhes.com/']
                    ],
                    [
                        ['text' => 'پشتیبانی', 'callback_data' => 'support']
                    ]
                ]
            ];
            sendMessage($chat_id, $welcome, $keyboard);
            break;
        case '/help':
            // List of available commands
            $help = "دستورات موجود:\n";
            $help .= "/start - شروع کار با ربات\n";
            $help .= "/help - نمایش راهنما\n";
            $help .= "/web - مشاهده وبسایت ما\n";
            $help .= "/afzayesh - نمادهای با بیشترین افزایش قیمت\n";
            $help .= "/nemad - جستجوی نماد بورسی\n";
            $help .= "/support - پشتیبانی\n";
            sendMessage($chat_id, $help);
            break;
        case '/web':
            // Send website link (as HTML hyperlink)
            $webText = "برای بازدید از وبسایت فراشاخص، روی لینک زیر کلیک کنید:";
            $webLink = "\n<a href=\"https://www.farashakhes.com/\">فراشاخص</a>";
            sendMessage($chat_id, $webText . $webLink);
            break;
        case '/afzayesh':
            // Provide info or link for top gainers
            $msg = "برای مشاهده نمادهای با بیشترین افزایش قیمت، به گزارش لحظه‌ای بازار فراشاخص مراجعه کنید:\n";
            $msg .= "https://www.farashakhes.com/report/market-persecond";
            sendMessage($chat_id, $msg);
            break;
        case '/nemad':
            // Ask user to enter symbol
            $msg = "لطفاً نماد بورسی مورد نظر خود را ارسال کنید:";
            sendMessage($chat_id, $msg);
            break;
        case '/support':
            // Trigger support menu (same as callback 'support')
            // We'll call the support menu directly
            handleSupportMenu($chat_id);
            break;
        default:
            // If message is not a command (does not start with /), treat as symbol search
            if (strpos($text, '/') === 0) {
                // Unknown command: notify user
                sendMessage($chat_id, "دستور نامشخص است. برای راهنمایی، /help را ارسال کنید.");
            } else {
                // Assume it's a stock symbol and send link options
                sendLinkOptions($chat_id, $text);
            }
            break;
    }
}

// Function to send support menu (used for /support or callback)
function handleSupportMenu($chat_id) {
    $msg = "برای دریافت پشتیبانی، لطفاً یکی از گزینه‌های زیر را انتخاب کنید:";
    // Inline keyboard with support options (email and Telegram channel as example)
    $keyboard = [
        'inline_keyboard' => [
            [
                ['text' => 'ارسال ایمیل', 'url' => 'mailto:support@farashakhes.com']
            ],
            [
                ['text' => 'کانال پشتیبانی', 'url' => 'https://t.me/FarashakhesSupport']
            ]
        ]
    ];
    sendMessage($chat_id, $msg, $keyboard);
}

// Function to send inline keyboard with symbol links
function sendLinkOptions($chat_id, $symbol) {
    // Assume $symbol is ticker code; encode it for URL
    $sym = urlencode($symbol);
    // Construct URLs (example sites for board, chart, production, sales)
    $boardUrl = "https://www.tsetmc.com/Loader.aspx?ParTree=151311&i={$sym}";
    $chartUrl = "https://www.farashakhes.com/report/symbol/{$sym}/technical-analysis-chart";
    $productionUrl = "https://www.bourseview.com/ProductionAndSales?symbol={$sym}";
    $salesUrl = "https://www.bourseview.com/ProductionAndSales?symbol={$sym}";
    // Inline keyboard with four options
    $keyboard = [
        'inline_keyboard' => [
            [
                ['text' => 'تابلو', 'url' => $boardUrl],
                ['text' => 'نمودار', 'url' => $chartUrl]
            ],
            [
                ['text' => 'تولید', 'url' => $productionUrl],
                ['text' => 'فروش', 'url' => $salesUrl]
            ]
        ]
    ];
    $text = "لینک‌های مربوط به نماد <b>{$symbol}</b>:";
    sendMessage($chat_id, $text, $keyboard);
}

// Function to handle callback queries (like support menu)
function handleCallback($chat_id, $data) {
    if ($data === 'support') {
        handleSupportMenu($chat_id);
    }
}

// Main logic: determine if update is a message or callback
if (isset($update['message'])) {
    $message = $update['message'];
    $chat_id = $message['chat']['id'];
    $text = isset($message['text']) ? $message['text'] : '';
    handleUserInput($chat_id, $text);
} elseif (isset($update['callback_query'])) {
    $callback = $update['callback_query'];
    $chat_id = $callback['message']['chat']['id'];
    $data = $callback['data'];
    handleCallback($chat_id, $data);
}
?>
