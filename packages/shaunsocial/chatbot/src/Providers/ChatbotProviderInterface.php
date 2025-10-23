<?php

namespace Packages\ShaunSocial\Chatbot\Providers;

interface ChatbotProviderInterface
{
    /**
     * Check if the provider configuration is valid
     *
     * @param array $config
     * @return array
     */
    public function checkConfig(array $config): array;

    /**
     * Send a message to the AI provider and get response
     *
     * @param string $message
     * @param array $config
     * @param array $context
     * @return array
     */
    public function sendMessage(string $message, array $config, array $context = []): array;

    /**
     * Get provider name
     *
     * @return string
     */
    public function getName(): string;

}
