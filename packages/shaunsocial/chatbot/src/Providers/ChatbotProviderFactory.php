<?php

namespace Packages\ShaunSocial\Chatbot\Providers;

use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;

class ChatbotProviderFactory
{
    protected Container $container;
    protected array $providers = [];

    public function __construct(Container $container)
    {
        $this->container = $container;
        $this->registerDefaultProviders();
    }

    /**
     * Register default providers
     */
    protected function registerDefaultProviders(): void
    {
        $this->providers = [
            'openai' => 'chatbot.provider.openai',
            'claude' => 'chatbot.provider.claude',
            'gemini' => 'chatbot.provider.gemini',
            'grok' => 'chatbot.provider.grok',
            'perplexity' => 'chatbot.provider.perplexity',
        ];
    }

    /**
     * Get a provider instance by key
     *
     * @param string $key
     * @return ChatbotProviderInterface
     * @throws InvalidArgumentException
     */
    public function getProvider(string $key): ChatbotProviderInterface
    {
        if (!isset($this->providers[$key])) {
            throw new InvalidArgumentException("Unknown chatbot provider: {$key}");
        }

        return $this->container->make($this->providers[$key]);
    }

    /**
     * Get all available provider keys
     *
     * @return array
     */
    public function getAvailableProviders(): array
    {
        return array_keys($this->providers);
    }

    /**
     * Check if a provider exists
     *
     * @param string $key
     * @return bool
     */
    public function hasProvider(string $key): bool
    {
        return isset($this->providers[$key]);
    }

    /**
     * Register a custom provider
     *
     * @param string $key
     * @param string $binding
     * @return void
     */
    public function registerProvider(string $key, string $binding): void
    {
        $this->providers[$key] = $binding;
    }

    /**
     * Get provider information
     *
     * @param string $key
     * @return array|null
     */
    public function getProviderInfo(string $key): ?array
    {
        if (!$this->hasProvider($key)) {
            return null;
        }

        try {
            $provider = $this->getProvider($key);
            return [
                'name' => $provider->getName(),
                'default_config' => $provider->getDefaultConfig(),
                'required_fields' => $provider->getRequiredFields(),
            ];
        } catch (\Exception $e) {
            return null;
        }
    }
}
