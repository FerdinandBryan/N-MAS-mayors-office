<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$messages = DB::table('messages')
    ->where(function($q) {
        $q->where(function($q2) {
            $q2->where('sender_id', 3)->where('receiver_id', 9);
        })->orWhere(function($q2) {
            $q2->where('sender_id', 9)->where('receiver_id', 3);
        });
    })
    ->orderBy('created_at')
    ->get(['id', 'sender_id', 'receiver_id', 'sender_type', 'message', 'created_at']);

foreach($messages as $msg) {
    printf("ID:%d | From:%d(%s) -> To:%d | %s | %s\n", 
        $msg->id, $msg->sender_id, $msg->sender_type, $msg->receiver_id, 
        substr($msg->message, 0, 30), $msg->created_at);
}
echo "\nTotal: " . $messages->count() . " messages\n";
