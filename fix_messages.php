<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== FIXING BROKEN MESSAGES ===\n\n";

// Get first admin ID
$adminId = DB::table('users')->where('is_admin', true)->value('id');
echo "First admin ID: $adminId\n\n";

// Count broken messages
$brokenCount = DB::table('messages')
    ->where('sender_id', 9)
    ->where('receiver_id', 0)
    ->count();

echo "Found $brokenCount messages with receiver_id = 0\n";

if ($brokenCount > 0) {
    // Fix them
    $updated = DB::table('messages')
        ->where('sender_id', 9)
        ->where('receiver_id', 0)
        ->update(['receiver_id' => $adminId]);
    
    echo "✓ Updated $updated messages to receiver_id = $adminId\n\n";
    
    // Verify the fix
    echo "=== VERIFYING CONVERSATION NOW ===\n";
    $messages = DB::table('messages')
        ->where(function($q) use ($adminId) {
            $q->where(function($q2) use ($adminId) {
                $q2->where('sender_id', $adminId)->where('receiver_id', 9);
            })->orWhere(function($q2) use ($adminId) {
                $q2->where('sender_id', 9)->where('receiver_id', $adminId);
            });
        })
        ->orderBy('created_at')
        ->get(['id', 'sender_id', 'receiver_id', 'sender_type', 'message']);
    
    foreach($messages as $msg) {
        $direction = $msg->sender_id == $adminId ? "ADMIN -> USER" : "USER -> ADMIN";
        printf("ID:%d | %s | %s | %s\n", 
            $msg->id, $direction, $msg->sender_type, substr($msg->message, 0, 30));
    }
    
    echo "\n✓ Total conversation messages: " . $messages->count() . "\n";
} else {
    echo "No broken messages found!\n";
}
