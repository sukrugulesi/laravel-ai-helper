<?php

namespace Sukrugulesi\LaravelAiHelper\Facades;

use Illuminate\Support\Facades\Facade;
use Sukrugulesi\LaravelAiHelper\AIManager;

/**
 * @method static string chat(array $messages, ?string $model = null, array $options = [])
 * @method static string complete(string $prompt, ?string $model = null, array $options = [])
 * @method static array request(string $method, string $uri, array $json = [])
 */
class AI extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AIManager::class;
    }
}
