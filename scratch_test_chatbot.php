<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\Chatbot\ChatbotService;

$chatbot = app(ChatbotService::class);

echo "--- TEST 1: 'Tôi muốn giảm cân' ---\n";
$res1 = $chatbot->handle("Tôi muốn giảm cân");
echo "Reply:\n" . $res1['reply'] . "\n";
echo "Intent: " . $res1['intent'] . "\n\n";

echo "--- TEST 2: 'Lọc nước dưới 50 calo' ---\n";
$res2 = $chatbot->handle("Lọc nước dưới 50 calo");
echo "Reply:\n" . $res2['reply'] . "\n";
echo "Intent: " . $res2['intent'] . "\n";
echo "Products count: " . count($res2['products']) . "\n";
foreach ($res2['products'] as $p) {
    echo "  - " . $p['name'] . " (" . ($p['calories'] ?? 'N/A') . " kcal)\n";
}
echo "\n";
