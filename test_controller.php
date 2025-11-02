<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing MessageController instantiation...\n";
try {
    $controller = new App\Http\Controllers\Api\MessageController();
    echo "✓ SUCCESS! MessageController loads without errors.\n";
} catch (Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
