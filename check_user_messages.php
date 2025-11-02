<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ALL 12 MESSAGES FROM USER 9 ===\n\n";
$messages = DB::table('messages')
    ->where('sender_id', 9)
    ->orderBy('created_at', 'desc')
    ->get(['id', 'sender_id', 'receiver_id', 'sender_type', 'message', 'created_at']);

foreach($messages as $msg) {
    printf("ID:%d | From:User#%d -> To:%d | Type:%s | %s | %s\n", 
        $msg->id, $msg->sender_id, $msg->receiver_id, 
        $msg->sender_type, substr($msg->message, 0, 40), $msg->created_at);
}
echo "\n" . str_repeat("=", 70) . "\n";
echo "Total: " . $messages->count() . " messages\n";

echo "\n=== MESSAGES TO ADMIN 3 ===\n";
$toAdmin3 = $messages->filter(fn($m) => $m->receiver_id == 3)->count();
echo "Messages to admin 3: " . $toAdmin3 . "\n";

echo "\n=== MESSAGES TO OTHER ADMINS ===\n";
$toOthers = $messages->filter(fn($m) => $m->receiver_id != 3);
foreach($toOthers as $msg) {
    printf("ID:%d -> To:%d | %s\n", $msg->id, $msg->receiver_id, substr($msg->message, 0, 40));
}
