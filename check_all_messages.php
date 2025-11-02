<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING ALL MESSAGES WITH receiver_id = 0 ===\n\n";

$brokenMessages = DB::table('messages')
    ->where('receiver_id', 0)
    ->get(['id', 'sender_id', 'receiver_id', 'sender_type', 'message', 'created_at']);

if ($brokenMessages->count() > 0) {
    echo "Found " . $brokenMessages->count() . " messages with receiver_id = 0:\n\n";
    foreach($brokenMessages as $msg) {
        printf("ID:%d | From:%d(%s) -> To:0 | %s | %s\n",
            $msg->id, $msg->sender_id, $msg->sender_type,
            substr($msg->message, 0, 30), $msg->created_at);
    }
    
    echo "\n\nDo you want to fix these? They should go to admin 3.\n";
} else {
    echo "✓ No messages with receiver_id = 0 found!\n\n";
    
    // Check the conversation now
    echo "=== CURRENT CONVERSATION (Admin 3 <-> User 9) ===\n";
    $messages = DB::table('messages')
        ->where(function($q) {
            $q->where(function($q2) {
                $q2->where('sender_id', 3)->where('receiver_id', 9);
            })->orWhere(function($q2) {
                $q2->where('sender_id', 9)->where('receiver_id', 3);
            });
        })
        ->orderBy('created_at')
        ->get(['id', 'sender_id', 'receiver_id', 'sender_type', 'message']);
    
    foreach($messages as $msg) {
        $direction = $msg->sender_id == 3 ? "ADMIN -> USER" : "USER -> ADMIN";
        printf("ID:%d | %s | %s\n", 
            $msg->id, $direction, substr($msg->message, 0, 40));
    }
    
    echo "\n✓ Total: " . $messages->count() . " messages\n";
}
