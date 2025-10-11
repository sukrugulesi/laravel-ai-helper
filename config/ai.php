<?php

return [
    'driver' => 'openai',
    'openai' => [
        'api_key' => env('OPENAI_API_KEY', ''),
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com'),
        'default_model' => env('OPENAI_MODEL', 'gpt-3.5-turbo'),
    ],
];
