<?php

namespace Packages\ShaunSocial\Chatbot;

use Illuminate\Support\ServiceProvider;
use Packages\ShaunSocial\Chatbot\Providers\ChatbotServiceProvider;

class ApplicationServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Register chatbot service provider
        $this->app->register(ChatbotServiceProvider::class);
        
        //add helpers
        foreach (glob(__DIR__.'/Helpers/*.php') as $file) {
            require_once $file;
        }
        
        //add config
        $this->mergeConfigFrom(__DIR__.'/../config/constant.php', 'shaun_chatbot');

        //add router
        foreach (glob(__DIR__.'/../routes/*.php') as $file) {
            $this->loadRoutesFrom($file);
        }

        //add migration
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Note: Seeders are loaded from the main database/seeders directory

        //add view
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'shaun_chatbot');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (! alreadyInstalled()) {
            return;
        }
    }
}
