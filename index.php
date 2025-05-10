<?php

$token = "6516225902:AAEPIGPUJqfP3EtOq-BwMWPQnZnN43KFMJ4";
$website = "https://api.telegram.org/bot" . $token;

$update = json_decode(file_get_contents("php://input"), TRUE);
$chatId = $update["message"]["chat"]["id"] ?? $update['callback_query']['message']['chat']['id'];
$message = $update["message"]["text"] ?? null;
$callback_data = $update['callback_query']['data'] ?? null;

function sendMessage($chatId, $text, $keyboard = null) {
    global $website;
    $data = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    if ($keyboard) {
        $data['reply_markup'] = json_encode(['inline_keyboard' => $keyboard]);
    }
    file_get_contents($website . "/sendMessage?" . http_build_query($data));
}

if ($message == "/start") {
    sendMessage($chatId, "به ربات خوش آمدید:", [
        [['text' => 'الگوها', 'callback_data' => 'patterns']],
        [['text' => 'گزارش ماهانه', 'callback_data' => 'monthly_report']],
        [['text' => 'چارتیک', 'callback_data' => 'chartic']],
        [['text' => 'فرا شاخص', 'url' => 'https://www.farashakhes.com/']],
        [['text' => 'طلا و ارز', 'callback_data' => 'gold_currency']],
        [['text' => 'جست‌وجوی نماد', 'callback_data' => 'search_symbol']],
        [['text' => 'پشتیبانی', 'url' => 'https://t.me/ghias_vand']]
    ]);
}

if ($callback_data) {
    switch ($callback_data) {
        case 'patterns':
            sendMessage($chatId, "الگوهای تحلیلی:", [
                [['text' => 'بازگشت', 'callback_data' => 'home']]
            ]);
            break;
        case 'monthly_report':
            sendMessage($chatId, "لینک گزارش ماهانه:", [
                [['text' => 'بازگشت', 'callback_data' => 'home']]]);
            break;
        case 'chartic':
            sendMessage($chatId, "وب‌سایت چارتیک:", [
                [['text' => 'ورود به چارتیک', 'url' => 'https://chartiq.com']],
                [['text' => 'بازگشت', 'callback_data' => 'home']]
            ]);
            break;
        case 'gold_currency':
            sendMessage($chatId, "انتخاب گزینه:", [
                [['text' => 'طلای ۱۸ عیار', 'callback_data' => 'gold_18']],
                [['text' => 'دلار آزاد', 'callback_data' => 'usd_free']],
                [['text' => 'تمامی بازارها', 'url' => 'https://www.tgju.org/']],
                [['text' => 'خانه', 'callback_data' => 'home']]
            ]);
            break;
        case 'gold_18':
            sendMessage($chatId, "قیمت طلای ۱۸ عیار:", [
                [['text' => 'tgju.org', 'url' => 'https://www.tgju.org/profile/geram18']],
                [['text' => 'tala.ir', 'url' => 'https://www.tala.ir/gold-price']],
                [['text' => 'نمودار آنلاین طلا', 'url' => 'https://servatmandi.com/Entity/Chart/5000000001102']],
                [['text' => 'بازگشت', 'callback_data' => 'gold_currency']]
            ]);
            break;<?php

$token = "6516225902:AAEPIGPUJqfP3EtOq-BwMWPQnZnN43KFMJ4";
$website = "https://api.telegram.org/bot" . $token;

$update = json_decode(file_get_contents("php://input"), TRUE);
$chatId = $update["message"]["chat"]["id"] ?? $update['callback_query']['message']['chat']['id'];
$message = $update["message"]["text"] ?? null;
$callback_data = $update['callback_query']['data'] ?? null;

function sendMessage($chatId, $text, $keyboard = null) {
    global $website;
    $data = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    if ($keyboard) {
        $data['reply_markup'] = json_encode(['inline_keyboard' => $keyboard]);
    }
    file_get_contents($website . "/sendMessage?" . http_build_query($data));
}

if ($message == "/start") {
    sendMessage($chatId, "به ربات خوش آمدید:", [
        [['text' => 'الگوها', 'callback_data' => 'patterns']],
        [['text' => 'گزارش ماهانه', 'callback_data' => 'monthly_report']],
        [['text' => 'چارتیک', 'callback_data' => 'chartic']],
        [['text' => 'فرا شاخص', 'url' => 'https://www.farashakhes.com/']],
        [['text' => 'طلا و ارز', 'callback_data' => 'gold_currency']],
        [['text' => 'جست‌وجوی نماد', 'callback_data' => 'search_symbol']],
        [['text' => 'پشتیبانی', 'url' => 'https://t.me/ghias_vand']]
    ]);
}

if ($callback_data) {
    switch ($callback_data) {
        case 'patterns':
            sendMessage($chatId, "الگوهای تحلیلی:", [
                [['text' => 'بازگشت', 'callback_data' => 'home']]
            ]);
            break;
        case 'monthly_report':
            sendMessage($chatId, "لینک گزارش ماهانه:", [
                [['text' => 'بازگشت', 'callback_data' => 'home']]]);
            break;
        case 'chartic':
            sendMessage($chatId, "وب‌سایت چارتیک:", [
                [['text' => 'ورود به چارتیک', 'url' => 'https://chartiq.com']],
                [['text' => 'بازگشت', 'callback_data' => 'home']]
            ]);
            break;
        case 'gold_currency':
            sendMessage($chatId, "انتخاب گزینه:", [
                [['text' => 'طلای ۱۸ عیار', 'callback_data' => 'gold_18']],
                [['text' => 'دلار آزاد', 'callback_data' => 'usd_free']],
                [['text' => 'تمامی بازارها', 'url' => 'https://www.tgju.org/']],
                [['text' => 'خانه', 'callback_data' => 'home']]
            ]);
            break;
        case 'gold_18':
            sendMessage($chatId, "قیمت طلای ۱۸ عیار:", [
                [['text' => 'tgju.org', 'url' => 'https://www.tgju.org/profile/geram18']],
                [['text' => 'tala.ir', 'url' => 'https://www.tala.ir/gold-price']],
                [['text' => 'نمودار آنلاین طلا', 'url' => 'https://servatmandi.com/Entity/Chart/5000000001102']],
                [['text' => 'بازگشت', 'callback_data' => 'gold_currency']]
            ]);
            break;
        case 'usd_free':
            sendMessage($chatId, "قیمت دلار آزاد:", [
                [['text' => 'آخرین قیمت', 'url' => 'https://www.tgju.org/profile/price_dollar_rl']],
                [['text' => 'نمودار دلار', 'url' => 'https://servatmandi.com/Entity/Chart/100000000001']],
                [['text' => 'بازگشت', 'callback_data' => 'gold_currency']]
            ]);
            break;
        case 'search_symbol':
            sendMessage($chatId, "برای جست‌وجوی نماد، آن را تایپ و ارسال کنید.", [
                [['text' => 'خانه', 'callback_data' => 'home']]
            ]);
            break;
        case 'home':
            sendMessage($chatId, "بازگشت به منوی اصلی:", [
                [['text' => 'الگوها', 'callback_data' => 'patterns']],
                [['text' => 'گزارش ماهانه', 'callback_data' => 'monthly_report']],
                [['text' => 'چارتیک', 'callback_data' => 'chartic']],
                [['text' => 'فرا شاخص', 'url' => 'https://www.farashakhes.com/']],
                [['text' => 'طلا و ارز', 'callback_data' => 'gold_currency']],
                [['text' => 'جست‌وجوی نماد', 'callback_data' => 'search_symbol']],
                [['text' => 'پشتیبانی', 'url' => 'https://t.me/ghias_vand']]
            ]);
            break;
    }
}

?>

        case 'usd_free':
            sendMessage($chatId, "قیمت دلار آزاد:", [
                [['text' => 'آخرین قیمت', 'url' => 'https://www.tgju.org/profile/price_dollar_rl']],
                [['text' => 'نمودار دلار', 'url' => 'https://servatmandi.com/Entity/Chart/100000000001']],
                [['text' => 'بازگشت', 'callback_data' => 'gold_currency']]
            ]);
            break;
        case 'search_symbol':
            sendMessage($chatId, "برای جست‌وجوی نماد، آن را تایپ و ارسال کنید.", [
                [['text' => 'خانه', 'callback_data' => 'home']]
            ]);
            break;
        case 'home':
            sendMessage($chatId, "بازگشت به منوی اصلی:", [
                [['text' => 'الگوها', 'callback_data' => 'patterns']],
                [['text' => 'گزارش ماهانه', 'callback_data' => 'monthly_report']],
                [['text' => 'چارتیک', 'callback_data' => 'chartic']],
                [['text' => 'فرا شاخص', 'url' => 'https://www.farashakhes.com/']],
                [['text' => 'طلا و ارز', 'callback_data' => 'gold_currency']],
                [['text' => 'جست‌وجوی نماد', 'callback_data' => 'search_symbol']],
                [['text' => 'پشتیبانی', 'url' => 'https://t.me/ghias_vand']]
            ]);
            break;
    }
}

?>
