<?php

return [
    'url' => env('OLLAMA_URL', 'http://192.168.88.232:11434'),
    'model' => env('OLLAMA_MODEL', 'qwen3.5:4b'),
    'timeout' => 180,
];
