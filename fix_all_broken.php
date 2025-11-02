<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== FINDING ALL BROKEN MESSAGES ===\n\n";

// Get ALL messages with receiver_id = 0 (not just from user 9)
$brokenMessages = DB::table('messages')
    ->where('receiver_id', 0)
    ->orWhereNull('receiver_id')
    ->get(['id', 'sender_id', 'receiver_id', 'sender_type', 'message', 'created_at']);

echo "Found " . $brokenMessages->count() . " messages with receiver_id = 0 or NULL:\n\n";

foreach($brokenMessages as $msg) {
    printf("ID:%d | From:%d(%s) -> To:%s | %s | %s\n",
        $msg->id, $msg->sender_id, $msg->sender_type,
        $msg->receiver_id ?? 'NULL',
        substr($msg->message, 0, 30), $msg->created_at);
}

if ($brokenMessages->count() > 0) {
    echo "\n=== FIXING THEM NOW ===\n";
    $adminId = DB::table('users')->where('is_admin', true)->value('id');
    echo "Assigning to admin ID: $adminId\n\n";
    
    $updated = DB::table('messages')
        ->where(function($q) {
            $q->where('receiver_id', 0)->orWhereNull('receiver_id');
        })
        ->update(['receiver_id' => $adminId]);
    
    echo "✓ Fixed $updated messages!\n";
}
