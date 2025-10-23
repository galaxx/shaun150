<?php

namespace Packages\ShaunSocial\Chatbot\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiProvider extends AbstractChatbotProvider
{
    protected array $defaultConfig = [
        'model' => 'gemini-1.5-pro',
        'temperature' => 0.7,
        'max_output_tokens' => 1000,
        'system_prompt' => 'You are a helpful AI assistant.'
    ];

    protected array $requiredFields = ['api_key'];

    public function getName(): string
    {
        return 'Gemini';
    }

    public function sendMessage(string $message, array $config, array $context = []): array
    {
        if (!$this->validateMessage($message)) {
            return $this->errorResponse(__('Invalid message format or length.'));
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/' .
                ($config['model'] ?? $this->defaultConfig['model']) . ':generateContent?key=' .
                $config['api_key'], [
                'contents' => $this->buildContents($message, $config, $context),
                'generationConfig' => [
                    'temperature' => (float) ($config['temperature'] ?? $this->defaultConfig['temperature']),
                    'maxOutputTokens' => (int) ($config['max_output_tokens'] ?? $this->defaultConfig['max_output_tokens']),
                ],
                'safetySettings' => [
                    [
                        'category' => 'HARM_CATEGORY_HARASSMENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_HATE_SPEECH',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

                return $this->successResponse('Message sent successfully', [
                    'response' => $content,
                    'usage' => $data['usageMetadata'] ?? [],
                    'model' => $config['model'] ?? $this->defaultConfig['model']
                ]);
            } else {
                $error = $response->json();
                Log::error('Gemini API Error', $error);

                return $this->errorResponse(
                    $error['error']['message'] ?? __('Failed to get response from Gemini')
                );
            }
        } catch (\Exception $e) {
            Log::error('Gemini Provider Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->errorResponse($e->getMessage());
        }
    }

    protected function buildContents(string $message, array $config, array $context): array
    {
        $contents = [];

        // Add system prompt if provided
        if (!empty($config['system_prompt'])) {
            $contents[] = [
                'role' => 'user',
                'parts' => [
                    ['text' => $config['system_prompt']]
                ]
            ];
        }

        // Add context messages if provided
        if (!empty($context['messages'])) {
            foreach ($context['messages'] as $contextMessage) {
                $contents[] = [
                    'role' => $contextMessage['role'] ?? 'user',
                    'parts' => [
                        ['text' => $contextMessage['content'] ?? '']
                    ]
                ];
            }
        }

        // Add current user message
        $contents[] = [
            'role' => 'user',
            'parts' => [
                ['text' => $message]
            ]
        ];

        return $contents;
    }
}
