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
    $userid     = $data->message->from->id;
    $chatid     = $data->message->chat->id;
    $messageid  = $data->message->message_id;
    $username   = '@' . $data->message->from->username;
    $lastname   = $data->message->from->last_name;
    $firstname  = $data->message->from->first_name;
    $textmessage= $data->message->text ?? null;
    $audio       = $data->message->audio->file_id ?? null;
    $caption     = $data->message->caption ?? null;
    $fileidphoto= $data->message->photo[2]->file_id ?? null;

} elseif (array_key_exists('callback_query', $data)) {
    $callbackid  = $data->callback_query->id;
    $userid      = $data->callback_query->from->id;
    $chatid      = $data->callback_query->message->chat->id;
    $messageid   = $data->callback_query->message->message_id;
    $username    = $data->callback_query->from->username;
    $firstname   = $data->callback_query->from->first_name;
    $textcallback= $data->callback_query->data;
    $callbackdata= $data->callback_query->data;
}



$telegram->sendMessage($userid ,$userid);









?>
