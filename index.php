<?php
// توکن ربات شما
$token = '6516225902:AAFY-U-8YhegvVWZy23YtFgGYoU6tr7Iivs';
$apiURL = "https://api.telegram.org/bot$token/";

// دریافت ورودی JSON از تلگرام
$content = file_get_contents("php://input");
$update = json_decode($content, true);

// بررسی وجود پیام
if (!isset($update["message"])) {
    exit();
}

$message = $update["message"];
$chat_id = $message["chat"]["id"];
$text = isset($message["text"]) ? $message["text"] : "";

// تابع ارسال پیام
function sendMessage($chat_id, $text, $reply_markup = null) {
    global $apiURL;
    $data = array(
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    );
    if ($reply_markup) {
        $data['reply_markup'] = json_encode($reply_markup);
    }
    $options = array(
        'http' => array(
            'method'  => 'POST',
            'header'  => "Content-Type:application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($data),
        )
    );
    $context  = stream_context_create($options);
    file_get_contents($apiURL . "sendMessage", false, $context);
}

// منوی اصلی
$main_menu = array(
    'inline_keyboard' => array(
        array(
            array('text' => 'گزارش ماهانه', 'callback_data' => 'monthly_report'),
            array('text' => 'چارتیک', 'callback_data' => 'chartiq')
        ),
        array(
            array('text' => 'جست‌وجوی نماد', 'callback_data' => 'search_symbol'),
            array('text' => 'فرا شاخص', 'url' => 'https://www.farashakhes.com/')
        ),
        array(
            array('text' => 'طلا و ارز', 'callback_data' => 'gold_fx')
        ),
        array(
            array('text' => 'پشتیبانی', 'url' => 'https://t.me/ghias_vand')
        )
    )
);

// منوی طلا و ارز
$gold_fx_menu = array(
    'inline_keyboard' => array(
        array(
            array('text' => 'طلای ۱۸ عیار', 'callback_data' => 'gold_18')
        ),
        array(
            array('text' => 'دلار آزاد', 'callback_data' => 'usd_free')
        ),
        array(
            array('text' => 'تمامی بازارها', 'url' => 'https://www.tgju.org/')
        ),
        array(
            array('text' => 'خانه', 'callback_data' => 'main_menu')
        )
    )
);

// منوی طلای ۱۸ عیار
$gold_18_menu = array(
    'inline_keyboard' => array(
        array(
            array('text' => 'قیمت طلای ۱۸ عیار (tgju.ir)', 'url' => 'https://www.tgju.org/profile/geram18')
        ),
        array(
            array('text' => 'قیمت طلای ۱۸ عیار (tala.ir)', 'url' => 'https://www.tala.ir/gold-price')
        ),
        array(
            array('text' => 'نمودار آنلاین طلا', 'url' => 'https://servatmandi.com/Entity/Chart/5000000001102')
        ),
        array(
            array('text' => 'بازگشت به صفحه قبل', 'callback_data' => 'gold_fx')
        )
    )
);

// منوی دلار آزاد
$usd_free_menu = array(
    'inline_keyboard' => array(
        array(
            array('text' => 'آخرین قیمت دلار آزاد', 'url' => 'https://www.tgju.org/profile/price_dollar_rl')
        ),
        array(
            array('text' => 'نمودار دلار', 'url' => 'https://servatmandi.com/Entity/Chart/100000000001')
        ),
        array(
            array('text' => 'بازگشت به صفحه قبل', 'callback_data' => 'gold_fx')
        )
    )
);

// بررسی نوع پیام
if (isset($message["text"])) {
    $text = $message["text"];
    if ($text == "/start") {
        sendMessage($chat_id, "یکی از گزینه‌ها را انتخاب کنید:", $main_menu);
    }
} elseif (isset($update["callback_query"])) {
    $callback = $update["callback_query"];
    $data = $callback["data"];
    $chat_id = $callback["message"]["chat"]["id"];
    $message_id = $callback["message"]["message_id"];

    // تابع ویرایش پیام
    function editMessage($chat_id, $message_id, $text, $reply_markup = null) {
        global $apiURL;
        $data = array(
            'chat_id' => $chat_id,
            'message_id' => $message_id,
            'text' => $text,
            'parse_mode' => 'HTML'
        );
        if ($reply_markup) {
            $data['reply_markup'] = json_encode($reply_markup);
        }
        $options = array(
            'http' => array(
                'method'  => 'POST',
                'header'  => "Content-Type:application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($data),
            )
        );
        $context  = stream_context_create($options);
        file_get_contents($apiURL . "editMessageText", false, $context);
    }

    // مدیریت دکمه‌ها
    switch ($data) {
        case 'monthly_report':
            editMessage($chat_id, $message_id, "در حال آماده‌سازی گزارش ماهانه ...", array(
                'inline_keyboard' => array(
                    array(
                        array('text' => 'خانه', 'callback_data' => 'main_menu')
                    )
                )
            ));
            break;
        case 'chartiq':
            editMessage($chat_id, $message_id, "چارتیک در دسترس است.", array(
                'inline_keyboard' => array(
                    array(
                        array('text' => 'خانه', 'callback_data' => 'main_menu')
                    )
                )
            ));
            break;
        case 'search_symbol':
            editMessage($chat_id, $message_id, "لطفاً نماد موردنظر را ارسال کنید.", array(
                'inline_keyboard' => array(
                    array(
                        array('text' => 'خانه', 'callback_data' => 'main_menu')
                    )
                )
            ));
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
