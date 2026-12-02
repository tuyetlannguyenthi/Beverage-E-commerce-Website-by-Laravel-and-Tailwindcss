<?php

return [
    'enabled' => (bool) env('N8N_ENABLED', false),
    'webhook_url' => rtrim((string) env('N8N_WEBHOOK_URL', 'http://127.0.0.1:5678'), '/'),
    'secret' => (string) env('N8N_WEBHOOK_SECRET', ''),
];
