<?php

return [
    'provider' => env('CHAT_PROVIDER', 'groq'),
    'groq' => [
        'key' => env('GROQ_API_KEY'),
        'url' => env('GROQ_URL', 'https://api.groq.com/openai/v1'),
        'model' => env('GROQ_MODEL', 'openai/gpt-oss-20b'),
        'timeout' => 40,
    ],
];
