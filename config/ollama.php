<?php

return [

    'base_url' => env(
        'OLLAMA_BASE_URL',
        'http://127.0.0.1:11434'
    ),

    'model' => env(
        'OLLAMA_MODEL',
        'qwen2.5:3b'
    ),

    'timeout' => (int) env(
        'OLLAMA_TIMEOUT',
        120
    ),

    'temperature' => (float) env(
        'OLLAMA_TEMPERATURE',
        0.1
    ),

    'top_p' => (float) env(
        'OLLAMA_TOP_P',
        0.85
    ),

    'repeat_penalty' => (float) env(
        'OLLAMA_REPEAT_PENALTY',
        1.1
    ),

    'keep_alive' => env(
        'OLLAMA_KEEP_ALIVE',
        '10m'
    ),

    'num_ctx' => (int) env(
        'OLLAMA_NUM_CTX',
        8192
    ),

    'num_predict' => (int) env(
        'OLLAMA_NUM_PREDICT',
        700
    ),

    'low_stock_threshold' => (int) env(
        'AI_LOW_STOCK_THRESHOLD',
        3
    ),

];
