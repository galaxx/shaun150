<?php

namespace Packages\ShaunSocial\Chatbot\Providers;

use Illuminate\Support\ServiceProvider;
use Packages\ShaunSocial\Chatbot\Providers\OpenAIProvider;
use Packages\ShaunSocial\Chatbot\Providers\ClaudeProvider;
use Packages\ShaunSocial\Chatbot\Providers\GeminiProvider;
use Packages\ShaunSocial\Chatbot\Providers\GrokProvider;
use Packages\ShaunSocial\Chatbot\Providers\PerplexityProvider;

class ChatbotServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register OpenAI Provider
        $this->app->bind('chatbot.provider.openai', function ($app) {
            return new OpenAIProvider();
        });

        // Register Claude Provider
        $this->app->bind('chatbot.provider.claude', function ($app) {
            return new ClaudeProvider();
        });

        // Register Gemini Provider
        $this->app->bind('chatbot.provider.gemini', function ($app) {
            return new GeminiProvider();
        });

        // Register Grok Provider
        $this->app->bind('chatbot.provider.grok', function ($app) {
            return new GrokProvider();
        });

        // Register Perplexity Provider
        $this->app->bind('chatbot.provider.perplexity', function ($app) {
            return new PerplexityProvider();
        });

        // Register provider factory
        $this->app->bind('chatbot.provider.factory', function ($app) {
            return new ChatbotProviderFactory($app);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
