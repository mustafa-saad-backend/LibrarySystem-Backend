<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OllamaService
{
    /**
     * Send messages to Ollama and return the generated answer.
     */
    public function chat(array $messages): string
    {
        $baseUrl = rtrim(
            (string) config('ollama.base_url'),
            '/'
        );

        if ($baseUrl === '') {
            throw new RuntimeException('OLLAMA_BASE_URL is not configured.');
        }

        $response = Http::acceptJson()
            ->connectTimeout(5)
            ->timeout((int) config('ollama.timeout', 120))
            ->post($baseUrl . '/api/chat', [
                'model' => config('ollama.model'),
                'messages' => $messages,
                'stream' => false,
                // Keep the model loaded briefly between questions to avoid
                // paying the model-load cost on every request.
                'keep_alive' => (string) config('ollama.keep_alive', '10m'),
                'options' => [
                    'temperature' => (float) config(
                        'ollama.temperature',
                        0.1
                    ),
                    'top_p' => (float) config('ollama.top_p', 0.85),
                    'repeat_penalty' => (float) config(
                        'ollama.repeat_penalty',
                        1.1
                    ),
                    // Keep the context bounded; Laravel sends only a short
                    // recent history plus permission-filtered library facts.
                    'num_ctx' => (int) config('ollama.num_ctx', 8192),
                    'num_predict' => (int) config('ollama.num_predict', 700),
                ],
            ]);

        $response->throw();

        $content = $response->json('message.content');

        if (! is_string($content) || trim($content) === '') {
            throw new RuntimeException(
                'Ollama returned an empty or invalid response.'
            );
        }

        return trim($content);
    }
}
