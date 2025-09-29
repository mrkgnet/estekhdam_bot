<?php
//--------------------------------------------------------------
require_once __DIR__ . "/configs/telegram.php";
require_once __DIR__ . "/configs/config.php";
require_once __DIR__ . "/configs/jdf.php";
//require_once __DIR__ . "/user/user-function-bot.php";
//require_once __DIR__ . "/admin/admin-function-bot.php";
//------------------------------------------------------------------
$update = file_get_contents("php://input");
file_put_contents(__DIR__ . '/result.txt', $update);
$update = json_decode($update, true);
$data = json_decode(file_get_contents("php://input"));
$telegram = new telegram();

if (array_key_exists('message', $data)) {
    $user_id     = $data->message->from->id;
    $chat_id     = $data->message->chat->id;
    $message_id  = $data->message->message_id;
    $user_name   = '@' . $data->message->from->username;
    $last_name   = $data->message->from->last_name;
    $first_name  = $data->message->from->first_name;
    $text_message= $data->message->text ?? null;
    $audio       = $data->message->audio->file_id ?? null;
    $caption     = $data->message->caption ?? null;
    $fileid_photo= $data->message->photo[2]->file_id ?? null;

} elseif (array_key_exists('callback_query', $data)) {
    $callback_id  = $data->callback_query->id;
    $user_id      = $data->callback_query->from->id;
    $chat_id      = $data->callback_query->message->chat->id;
    $message_id   = $data->callback_query->message->message_id;
    $user_name    = $data->callback_query->from->username;
    $first_name   = $data->callback_query->from->first_name;
    $text_callback= $data->callback_query->data;
    $callback_data= $data->callback_query->data;
}

$time_stamp   = time();
$time_persion = jdate('Y/n/j-H:i:s');

$telegram->sendMessage($user_id, 'welcome to');
?>
