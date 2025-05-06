<?php

$token = "6516225902:AAFY-U-8YhegvVWZy23YtFgGYoU6tr7Iivs";
$apiURL = "https://api.telegram.org/bot$token/";
$update = json_decode(file_get_contents("php://input"), true);

file_put_contents("update.log", json_encode($update));

function sendMessage($chatId, $message, $replyMarkup = null) {
    global $apiURL;
    $url = $apiURL . "sendMessage";
    $postData = [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML'
    ];
    if ($replyMarkup) {
        $postData['reply_markup'] = $replyMarkup;
    }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

function sendMainMenu($chatId) {
    $keyboard = [
        'inline_keyboard' => [
            [
                ['text' => '📉 روند بازار', 'callback_data' => 'ronde_bazar'],
                ['text' => '〽️ الگوها', 'url' => 'https://bv.emofid.com/filter/tech']
            ],
            [
                ['text' => '💎 فروش ماهانه شرکت ها', 'callback_data' => 'forosh_mahane'],
                ['text' => '♨️ فراشاخص', 'url' => 'https://www.farashakhes.com/']
            ],
            [
                ['text' => '📢 چارتــــیک', 'url' => 'https://d.chartic.app/market'],
                ['text' => '🔍 جستجوی نماد', 'callback_data' => 'link_maker']
            ],
            [
                ['text' => '👨‍💻 پشتیبانی', 'url' => 'https://t.me/ghias_vand']
            ]
        ]
    ];
    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "🙋 خوش آمدید\nلطفا یکی از گزینه‌های زیر را انتخاب کنید:", $replyMarkup);
}

if (isset($update["message"])) {
    $chatId = $update["message"]["chat"]["id"];
    $text = $update["message"]["text"] ?? '';

    if ($text === "/start") {
        sendMainMenu($chatId);
    } elseif ($text === "/help") {
        sendMessage($chatId, "راهنما: برای دریافت اطلاعات از دکمه‌های زیر استفاده کنید.");
    } elseif ($text === "/nemad") {
        sendMessage($chatId, "لطفا نام نماد مورد نظر خود را وارد کنید:");
        file_put_contents("state_$chatId.txt", "waiting_symbol");
    } else {
        $state = @file_get_contents("state_$chatId.txt");
        if ($state == "waiting_symbol") {
            sendLinkOptions($chatId, $text);
            unlink("state_$chatId.txt");
        }
    }
} elseif (isset($update["callback_query"])) {
    $chatId = $update["callback_query"]["message"]["chat"]["id"];
    $data = $update["callback_query"]["data"];

    if ($data === "link_maker") {
        sendMessage($chatId, "لطفا نام نماد مورد نظر خود را وارد کنید:");
        file_put_contents("state_$chatId.txt", "waiting_symbol");
    } elseif ($data === "ronde_bazar") {
        sendMessage($chatId, "لینک روند بازار: https://www.tgju.org/profile/market-view");
    } elseif ($data === "forosh_mahane") {
        sendMessage($chatId, "لینک گزارش فروش ماهانه: https://www.tgju.org/");
    }
}

function sendLinkOptions($chatId, $symbol) {
    $keyboard = [
        'inline_keyboard' => [
            [
                ['text' => "♻️ تابلوی نماد $symbol", 'url' => "https://bonibo.ir/board/" . urlencode($symbol)],
                ['text' => "〽️ نمودار قیمتی $symbol", 'url' => "https://isignal.ir/stock/" . urlencode($symbol)]
            ],
            [
                ['text' => "📊 تولید و فروش $symbol", 'url' => "https://bonibo.ir/profit-loss/" . urlencode($symbol)]
            ],
            [
                ['text' => '🔍 جست و جوی نماد جدید', 'callback_data' => 'link_maker'],
                ['text' => '🏠 منوی اصلی', 'callback_data' => 'main_menu']
            ]
        ]
    ];
    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "لینک‌های مرتبط با نماد $symbol:", $replyMarkup);
}

?>
