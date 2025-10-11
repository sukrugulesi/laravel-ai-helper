<?php

namespace Sukrugulesi\LaravelAiHelper;

use Illuminate\Support\ServiceProvider;

class AIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/ai.php', 'ai');

        $this->app->singleton(AIManager::class, function ($app) {
            return new AIManager(
                config('ai.openai.api_key'),
                config('ai.openai.base_url'),
                config('ai.openai.default_model'),
                null
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/ai.php' => config_path('ai.php'),
            ], 'config');
        }
    }
}
