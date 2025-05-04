<?php
$API_KEY = "7050909428:AAFpP2RQQRSVeqpfXZK97X26IFYcgKk6Gms";
$admin = "YOUR_TELEGRAM_ID";
$update = json_decode(file_get_contents("php://input"), TRUE);
$message = $update["message"];
$text = $message["text"];
$chat_id = $message["chat"]["id"];

function sendMessage($chat_id, $text, $reply_markup = null) {
    $url = "https://api.telegram.org/bot" . $GLOBALS['API_KEY'] . "/sendMessage";
    $post_fields = [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    if ($reply_markup) {
        $post_fields['reply_markup'] = json_encode($reply_markup);
    }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
    curl_exec($ch);
    curl_close($ch);
}

if ($text == "/start") {
    $keyboard = [
        'keyboard' => [
            [['text' => "پیام خالی"]],
            [['text' => "نمادهای خاص"]],
            [['text' => "کاراکترهای تزئینی"]],
            [['text' => "متفرقه"]]
        ],
        'resize_keyboard' => true
    ];
    sendMessage($chat_id, "به ربات خوش آمدید. یکی از گزینه‌ها را انتخاب کنید:", $keyboard);
}

if ($text == "پیام خالی") {
    sendMessage($chat_id, "ㅤ");
}

if ($text == "نمادهای خاص") {
    $arrows = "➜➤➲➩➯➶➷➸➺➻➼➽➾➚➛➝➞➟➠➢➣↘↙↖↗↺↻↴↵⇦⇧⇨⇩⇪";
    $stars = "★✫✯✬✭✮✰✶✷✹✺✻✼✽✾✿❀❁❂❃❉❊❋";
    $shapes = "■□▢▣▤▥▦▧▨▩▬▲△▼▽◆◇○●◉◎◍◐◑◒◓◔◕◖◗◘◙◚◛◜◝◞◟◠◡";
    $misc = "✎✄✃✁™®©✓✘✚✛✜✢✣✤✥✦✧✩✪✫§¶☞☛☚☜☝☟";

    sendMessage($chat_id, "<b>فلش‌ها:</b>\n$arrows");
    sendMessage($chat_id, "<b>ستاره‌ها:</b>\n$stars");
    sendMessage($chat_id, "<b>اشکال و قاب‌ها:</b>\n$shapes");
    sendMessage($chat_id, "<b>نمادهای متفرقه:</b>\n$misc");
}

if ($text == "کاراکترهای تزئینی") {
    sendMessage($chat_id, "༻༺´--`ɞʚ࿐꧁꧂ミ҂ꖂꖅ♨︎෴彡༒シヅツ乡⊰⊱ღ❤︎დ✇✘♩❦۵♀︎♂︎$♮♭♬♫");
}

if ($text == "متفرقه") {
    sendMessage($chat_id, "⇆ㅤ◁ㅤ ❚❚ㅤ ▷ㅤ↻▶︎ ●──── 5:35
︻╦╤──╤╦︻︻デ═一╾━╤デ╦︻︻┳デ═—︻╦╤─▄︻̷̿┻̿═━一︻┳═一
☈︎☇︎♁︎♚︎♛︎♕︎♔︎♟︎♞︎♝︎♜︎♖︎♗︎♘︎♙︎⚀︎⚁︎♣︎♠︎♥︎♦︎");
}
