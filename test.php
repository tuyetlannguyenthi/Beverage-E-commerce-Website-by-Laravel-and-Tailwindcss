<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$orders = App\Models\Order::all();
foreach($orders as $o) {
    if ($o->id == 32) {
        echo 'ID: '.$o->id.' Status: '.json_encode($o->status). ' Type: '.gettype($o->status).PHP_EOL;
    }
}
