<?php

namespace Packages\ShaunSocial\Chatbot\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GrokProvider extends AbstractChatbotProvider
{
    protected array $defaultConfig = [
        'api_key' => '',
        'model' => 'grok-beta',
        'temperature' => 0.7,
        'max_tokens' => 1000,
        'system_prompt' => 'You are a helpful AI assistant.'
    ];

    protected array $requiredFields = ['api_key'];

    public function checkConfig(array $config): array
    {
        // Check required fields first
        $parentCheck = parent::checkConfig($config);
        if (!$parentCheck['status']) {
            return $parentCheck;
        }

        return [
            'status' => true,
            'message' => 'Configuration is valid.'
        ];
    }

    public function getName(): string
    {
        return 'Grok';
    }

    public function sendMessage(string $message, array $config, array $context = []): array
    {
        if (!$this->validateMessage($message)) {
            return $this->errorResponse(__('Invalid message format or length.'));
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $config['api_key'],
                'Content-Type' => 'application/json',
            ])->post('https://api.x.ai/v1/chat/completions', [
                'model' => $config['model'] ?? $this->defaultConfig['model'],
                'messages' => $this->buildMessages($message, $config, $context),
                'temperature' => (float) ($config['temperature'] ?? $this->defaultConfig['temperature']),
                'max_tokens' => (int) ($config['max_tokens'] ?? $this->defaultConfig['max_tokens']),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['choices'][0]['message']['content'] ?? '';

                return $this->successResponse('Message sent successfully', [
                    'response' => $content,
                    'usage' => $data['usage'] ?? [],
                    'model' => $data['model'] ?? ''
                ]);
            } else {
                $error = $response->json();
                Log::error('Grok API Error', $error);

                $errorMessage = $error['error']['message'] ?? __('Failed to get response from Grok');

                // Handle specific model errors
                if (strpos($errorMessage, 'does not exist') !== false || strpos($errorMessage, 'not have access') !== false) {
                    $errorMessage = __('Model not available. Please check your Grok subscription or try a different model.');
                }

                return $this->errorResponse($errorMessage);
            }
        } catch (\Exception $e) {
            Log::error('Grok Provider Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->errorResponse($e->getMessage());
        }
    }

    protected function buildMessages(string $message, array $config, array $context): array
    {
        $messages = [];

        // Add system prompt if provided
        if (!empty($config['system_prompt'])) {
            $messages[] = [
                'role' => 'system',
                'content' => $config['system_prompt']
            ];
        }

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
