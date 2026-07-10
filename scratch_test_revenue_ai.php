<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\backend\RevenueController;
use Illuminate\Http\Request;

$controller = app(RevenueController::class);

$request = new Request([
    'type' => 'general',
    'date_range' => '30days'
]);

echo "--- TESTING REVENUE AI ANALYSIS ---\n";
try {
    $response = $controller->aiAnalyze($request);
    $data = json_decode($response->getContent(), true);
    
    if (isset($data['success']) && $data['success']) {
        echo "Success: YES\n";
        echo "Analysis length: " . strlen($data['analysis']) . " chars\n";
        echo "Preview:\n" . substr($data['analysis'], 0, 500) . "...\n";
    } else {
        echo "Success: NO\n";
        echo "Message: " . ($data['message'] ?? 'N/A') . "\n";
        echo "Error: " . ($data['error'] ?? 'N/A') . "\n";
    }
} catch (\Throwable $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
