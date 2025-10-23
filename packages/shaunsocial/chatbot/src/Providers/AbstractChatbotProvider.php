<?php

namespace Packages\ShaunSocial\Chatbot\Providers;

abstract class AbstractChatbotProvider implements ChatbotProviderInterface
{
    /**
     * Default configuration values
     *
     * @var array
     */
    protected array $defaultConfig = [];

    /**
     * Required configuration fields
     *
     * @var array
     */
    protected array $requiredFields = [];

    /**
     * Check if the provider configuration is valid
     *
     * @param array $config
     * @return array
     */
    public function checkConfig(array $config): array
    {
        // Check required fields
        foreach ($this->requiredFields as $field) {
            if (empty($config[$field])) {
                return [
                    'status' => false,
                    'message' => "The {$field} field is required."
                ];
            }
        }

        return [
            'status' => true,
            'message' => 'Configuration is valid.'
        ];
    }

    /**
     * Get default configuration
     *
     * @return array
     */
    public function getDefaultConfig(): array
    {
        return $this->defaultConfig;
    }

    /**
     * Get required fields
     *
     * @return array
     */
    public function getRequiredFields(): array
    {
        return $this->requiredFields;
    }

    /**
     * Validate message before sending
     *
     * @param string $message
     * @return bool
     */
    protected function validateMessage(string $message): bool
    {
        return !empty(trim($message)) && strlen($message) <= 4000;
    }

    /**
     * Format error response
     *
     * @param string $message
     * @return array
     */
    protected function errorResponse(string $message): array
    {
        return [
            'status' => false,
            'message' => $message,
            'data' => null
        ];
    }

    /**
     * Format success response
     *
     * @param string $message
     * @param array $data
     * @return array
     */
    protected function successResponse(string $message, array $data = []): array
    {
        return [
            'status' => true,
            'message' => $message,
            'data' => $data
        ];
    }
}
