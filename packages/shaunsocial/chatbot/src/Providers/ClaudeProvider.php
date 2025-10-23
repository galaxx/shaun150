<?php

namespace Packages\ShaunSocial\Chatbot\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ClaudeProvider extends AbstractChatbotProvider
{
    protected array $defaultConfig = [
        'model' => 'claude-3-sonnet-20240229',
        'temperature' => 0.7,
        'max_tokens' => 1000,
        'system_prompt' => 'You are a helpful AI assistant.'
    ];

    protected array $requiredFields = ['api_key'];

    public function getName(): string
    {
        return 'Claude';
    }

    public function sendMessage(string $message, array $config, array $context = []): array
    {
        if (!$this->validateMessage($message)) {
            return $this->errorResponse(__('Invalid message format or length.'));
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => $config['api_key'],
                'Content-Type' => 'application/json',
                'anthropic-version' => '2023-06-01'
            ])->post('https://api.anthropic.com/v1/messages', [
                'model' => $config['model'] ?? $this->defaultConfig['model'],
                'max_tokens' => (int) ($config['max_tokens'] ?? $this->defaultConfig['max_tokens']),
                'temperature' => (float) ($config['temperature'] ?? $this->defaultConfig['temperature']),
                'messages' => $this->buildMessages($message, $config, $context),
                'system' => $config['system_prompt'] ?? $this->defaultConfig['system_prompt']
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['content'][0]['text'] ?? '';

                return $this->successResponse('Message sent successfully', [
                    'response' => $content,
                    'usage' => $data['usage'] ?? [],
                    'model' => $data['model'] ?? ''
                ]);
            } else {
                $error = $response->json();
                Log::error('Claude API Error', $error);

                return $this->errorResponse(
                    $error['error']['message'] ?? __('Failed to get response from Claude')
                );
            }
        } catch (\Exception $e) {
            Log::error('Claude Provider Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->errorResponse($e->getMessage());
        }
    }

    protected function buildMessages(string $message, array $config, array $context): array
    {
        $messages = [];

        // Add context messages if provided
        if (!empty($context['messages'])) {
            foreach ($context['messages'] as $contextMessage) {
                $messages[] = [
                    'role' => $contextMessage['role'] ?? 'user',
                    'content' => $contextMessage['content'] ?? ''
                ];
            }
        }

        // Add current user message
        $messages[] = [
            'role' => 'user',
            'content' => $message
        ];

        return $messages;
    }
}
