<?php

return [
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'project_id' => env('GEMINI_PROJECT_ID', '803650619869'),
        'project_name' => env('GEMINI_PROJECT_NAME', 'nước giải khát'),
        'model' => env('GEMINI_MODEL', 'gemini-2.0-flash'),
        'fallback_model' => env('GEMINI_FALLBACK_MODEL', 'gemini-1.5-flash'),
        'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        'temperature' => 0.4,
        'max_output_tokens' => 1200,
    ],

    'memory' => [
        'max_turns' => 6,
    ],

    'policies_path' => storage_path('app/chatbot/policies'),
    'vector_index_path' => storage_path('app/chatbot/vector_index.json'),

    'shop' => [
        'name' => 'LanShop',
        'hotline' => '1900 1234',
        'address' => 'Quận 1, TP. Hồ Chí Minh',
    ],
];
