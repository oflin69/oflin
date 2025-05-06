<?php
// توکن ربات شما
$token = '6516225902:AAFY-U-8YhegvVWZy23YtFgGYoU6tr7Iivs';
$apiURL = "https://api.telegram.org/bot$token/";

// دریافت ورودی JSON از تلگرام
$content = file_get_contents("php://input");
$update = json_decode($content, true);

// بررسی وجود پیام
if (!isset($update["message"]) && !isset($update["callback_query"])) {
    exit();
}

// تابع ارسال درخواست به API تلگرام با استفاده از cURL
function sendRequest($method, $data) {
    global $apiURL;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiURL . $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

// تابع ارسال پیام
function sendMessage($chat_id, $text, $reply_markup = null) {
    $data = [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    if ($reply_markup) {
        $data['reply_markup'] = json_encode($reply_markup);
    }
    sendRequest("sendMessage", $data);
}

// تابع ویرایش پیام
function editMessage($chat_id, $message_id, $text, $reply_markup = null) {
    $data = [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    if ($reply_markup) {
        $data['reply_markup'] = json_encode($reply_markup);
    }
    sendRequest("editMessageText", $data);
}

// منوی اصلی
$main_menu = [
    'inline_keyboard' => [
        [
            ['text' => 'گزارش ماهانه', 'callback_data' => 'monthly_report'],
            ['text' => 'چارتیک', 'callback_data' => 'chartiq']
        ],
        [
            ['text' => 'جست‌وجوی نماد', 'callback_data' => 'search_symbol'],
            ['text' => 'فرا شاخص', 'url' => 'https://www.farashakhes.com/']
        ],
        [
            ['text' => 'طلا و ارز', 'callback_data' => 'gold_fx']
        ],
        [
            ['text' => 'پشتیبانی', 'url' => 'https://t.me/ghias_vand']
        ]
    ]
];

// منوی طلا و ارز
$gold_fx_menu = [
    'inline_keyboard' => [
        [
            ['text' => 'طلای ۱۸ عیار', 'callback_data' => 'gold_18']
        ],
        [
            ['text' => 'دلار آزاد', 'callback_data' => 'usd_free']
        ],
        [
            ['text' => 'تمامی بازارها', 'url' => 'https://www.tgju.org/']
        ],
        [
            ['text' => 'خانه', 'callback_data' => 'main_menu']
        ]
    ]
];

// منوی طلای ۱۸ عیار
$gold_18_menu = [
    'inline_keyboard' => [
        [
            ['text' => 'قیمت طلای ۱۸ عیار (tgju.ir)', 'url' => 'https://www.tgju.org/profile/geram18']
        ],
        [
            ['text' => 'قیمت طلای ۱۸ عیار (tala.ir)', 'url' => 'https://www.tala.ir/gold-price']
        ],
        [
            ['text' => 'نمودار آنلاین طلا', 'url' => 'https://servatmandi.com/Entity/Chart/5000000001102']
        ],
        [
            ['text' => 'بازگشت به صفحه قبل', 'callback_data' => 'gold_fx']
        ]
    ]
];

// منوی دلار آزاد
$usd_free_menu = [
    'inline_keyboard' => [
        [
            ['text' => 'آخرین قیمت دلار آزاد', 'url' => 'https://www.tgju.org/profile/price_dollar_rl']
        ],
        [
            ['text' => 'نمودار دلار', 'url' => 'https://servatmandi.com/Entity/Chart/100000000001']
        ],
        [
            ['text' => 'بازگشت به صفحه قبل', 'callback_data' => 'gold_fx']
        ]
    ]
];

// بررسی نوع پیام
if (isset($update["message"])) {
    $message = $update["message"];
    $chat_id = $message["chat"]["id"];
    $text = isset($message["text"]) ? $message["text"] : "";

    if ($text == "/start") {
        sendMessage($chat_id, "یکی از گزینه‌ها را انتخاب کنید:", $main_menu);
    }
} elseif (isset($update["callback_query"])) {
    $callback = $update["callback_query"];
    $data = $callback["data"];
    $chat_id = $callback["message"]["chat"]["id"];
    $message_id = $callback["message"]["message_id"];

    // مدیریت دکمه‌ها
    switch ($data) {
        case 'monthly_report':
            editMessage($chat_id, $message_id, "در حال آماده‌سازی گزارش ماهانه ...", [
                'inline_keyboard' => [
                    [['text' => 'خانه', 'callback_data' => 'main_menu']]
                ]
            ]);
            break;
        case 'chartiq':
            editMessage($chat_id, $message_id, "چارتیک در دسترس است.", [
                'inline_keyboard' => [
                    [['text' => 'خانه', 'callback_data' => 'main_menu']]
                ]
            ]);
            break;
        case 'search_symbol':
            editMessage($chat_id, $message_id, "لطفاً نماد موردنظر را ارسال کنید.", [
                'inline_keyboard' => [
                    [['text' => 'خانه', 'callback_data' => 'main_menu']]
                ]
            ]);
            break;
        case 'gold_fx':
            editMessage($chat_id, $message_id, "انتخاب کنید:", $gold_fx_menu);
            break;
        case 'gold_18':
            editMessage($chat_id, $message_id, "طلای ۱۸ عیار:", $gold_18_menu);
            break;
        case 'usd_free':
            editMessage($chat_id, $message_id, "دلار آزاد:", $usd_free_menu);
            break;
        case 'main_menu':
            editMessage($chat_id, $message_id, "یکی از گزینه‌ها را انتخاب کنید:", $main_menu);
            break;
    }
}
?>
