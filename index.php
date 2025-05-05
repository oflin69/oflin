<?php

$token = "6516225902:AAFY-U-8YhegvVWZy23YtFgGYoU6tr7Iivs";
$apiURL = "https://api.telegram.org/bot$token/";

$update = json_decode(file_get_contents("php://input"), true);
file_put_contents("update.log", json_encode($update));

$chatId = $update["message"]["chat"]["id"] ?? null;
$messageId = $update["message"]["message_id"] ?? null;
$text = $update["message"]["text"] ?? null;

if ($text === "/start") {
    sendMainMenu($chatId);
} elseif ($text === "/web") {
    sendWebLink($chatId);
} elseif ($text === "/help") {
    sendDataLink($chatId);
    sendMajameLink($chatId);
    sendTaghadomLink($chatId);
} elseif ($text === "/afzayesh") {
    sendAfzayeshLink($chatId);
} elseif ($text === "/nemad") {
    sendLinkMakerPrompt($chatId);
    sendMapbLink($chatId);
    handleUserInput($chatId, $text);
} elseif (isset($update["callback_query"])) {
    $callbackQuery = $update["callback_query"];
    $chatId = $callbackQuery["message"]["chat"]["id"];
    $messageId = $callbackQuery["message"]["message_id"];
    $data = $callbackQuery["data"];

    if ($data === "supportt") {
        sendSupporttMenu($chatId, $messageId);
    } elseif ($data === "main_menu") {
        sendMainMenu($chatId);
    } elseif ($data === "پشتیبانی") {
        sendSupporttMenu($chatId, $messageId);
    } elseif ($data === "online_prices") {
        sendLinkMakerPrompt($chatId);
        sendForosh($chatId);
    }
}

function sendMainMenu($chatId) {
    $keyboard = [
        'inline_keyboard' => [
            [
                ['text' => '📉 روند بازار', 'callback_data' => 'پشتیبانی'],
            ],
            [
                ['text' => '〽️ الگوها', 'url' => 'https://bv.emofid.com/filter/tech'],
                ['text' => '💎 فروش ماهانه شرکت ها', 'callback_data' => 'forosh_mahane'],
                ['text' => '♨️ فراشاخص', 'url' => 'http://168.119.103.207:8899/report/market-persecond']
            ],
            [
                ['text' => '📢 چارتــــیک', 'url'=> 'https://d.chartic.app/market'],
            ],
            [
                ['text' => '🔍جستجوی نماد', 'callback_data' => 'link_maker']
            ],
            [
                ['text' => '👨‍💻 پشتیبانی', 'callback_data' => 'پشتیبانی'],
            ]
        ]
    ];

    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "🙋خوش آمد\n برای ادامه، لطفا یکی از گزینه های زیر را انتخاب کنید:", $replyMarkup);
}

function sendLinkMakerPrompt($chatId) {
    sendMessage($chatId, "لطفا نام نماد مورد نظر خود را وارد کنید:");
    file_put_contents("state_$chatId.txt", "waiting_symbol");
}

function sendMapbLink($chatId) {
    $keyboard = [
        'inline_keyboard' => [
            [['text' => '🏠 منوی اصلی', 'callback_data' => 'main_menu']]
        ]
    ];
    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "https://www.sahamyab.com/heatmap", $replyMarkup);
}

function sendSupporttMenu($chatId, $messageId) {
    $keyboard = [
        'inline_keyboard' => [
            [
                ['text' => '🔱بورس تریدر', 'url' => 'https://bourse-trader.ir/'],
                ['text' => '👁️ بورس ویو', 'url' => 'https://www.bourseview.com/home/#/stockmarket/market']
            ],
            [
                ['text' => '🏠 منوی اصلی', 'callback_data' => 'main_menu']
            ]
        ]
    ];

    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "لطفا یکی از گزینه ها را انتخاب کنید : ", $replyMarkup);
}

function sendDataLink($chatId) {
    $keyboard = [
        'inline_keyboard' => [
            [['text' => 'مشاهده اطلاعات بازار', 'url' => 'https://ebidar.com/analyse/top-ten/']],
            [['text' => '🏠 منوی اصلی', 'callback_data' => 'main_menu']]
        ]
    ];

    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "اطلاعات بازار:", $replyMarkup);
}

function sendMajameLink($chatId) {
    $keyboard = [
        'inline_keyboard' => [
            [['text' => 'مشاهده آخرین مجامع', 'url' => 'https://ebidar.com/analyse/top-ten/']],
            [['text' => '🏠 منوی اصلی', 'callback_data' => 'main_menu']]
        ]
    ];
    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "آخرین مجامع:", $replyMarkup);
}

function sendTaghadomLink($chatId) {
    $keyboard = [
        'inline_keyboard' => [
            [['text' => 'مشاهده حق تقدم', 'url' => 'https://www.tgbourse.com/signals/warrants']],
            [['text' => '🏠 منوی اصلی', 'callback_data' => 'main_menu']]
        ]
    ];
    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "حق تقدم‌ها:", $replyMarkup);
}

function sendAfzayeshLink($chatId) {
    $keyboard = [
        'inline_keyboard' => [
            [['text' => 'مشاهده افزایش سرمایه', 'url' => 'https://www.tgbourse.com/signals/capital']],
            [['text' => '🏠 منوی اصلی', 'callback_data' => 'main_menu']]
        ]
    ];
    $replyMarkup = json_encode($keyboard);
    sendMessage($chatId, "افزایش سرمایه:", $replyMarkup);
}

function sendWebLink($chatId) {
    sendMessage($chatId, "https://bv.emofid.com/filter/fund");
}

function sendMessage($chatId, $message, $replyMarkup = null) {
    global $apiURL;
    $url = $apiURL . "sendMessage";
    $postData = [
        'chat_id' => $chatId,
        'text' => $message
    ];

    if ($replyMarkup) {
        $postData['reply_markup'] = $replyMarkup;
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    if ($response === false) {
        error_log('cURL Error: ' . curl_error($ch));
    }

    curl_close($ch);
}

function deleteMessage($chatId, $messageId) {
    global $apiURL;
    $url = $apiURL . "deleteMessage?chat_id=$chatId&message_id=$messageId";
    file_get_contents($url);
}

?>
