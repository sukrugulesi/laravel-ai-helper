# Laravel AI Helper

Ultra-lightweight OpenAI wrapper for Laravel apps. Provides a fluent facade:

```php
AI::chat([...]);
AI::complete('Write a tagline for a Laravel AI helper package.');
```

Focus: zero config ceremony, simple method names, publishable config, easy to extend.

## Features

- `AI::chat()` — Chat Completions (messages array)
- `AI::complete()` — Legacy style single prompt completions
- Config publish (`ai.php`) with API key, base URL, default model
- Auto-discovered service provider + `AI` facade
- Swappable underlying HTTP client (Guzzle injected)
- Small and readable codebase

## Installation

### 1. Via local path (monorepo style)
If you keep the package inside `packages/laravel-ai-helper` of your Laravel project:

Add to your root `composer.json`:

```jsonc
{
  "repositories": [
    { "type": "path", "url": "packages/laravel-ai-helper" }
  ],
  "require": {
    "sukrugulesi/laravel-ai-helper": "*"
  }
}
```

Then run:

```bash
composer update sukrugulesi/laravel-ai-helper
```

### 2. Via VCS (GitHub) directly
If not yet on Packagist you can require by VCS repository:

```jsonc
{
  "repositories": [
    { "type": "vcs", "url": "https://github.com/sukrugulesi/laravel-ai-helper" }
  ],
  "require": {
    "sukrugulesi/laravel-ai-helper": "^0.1" // or dev-main
  }
}
```

Then:

```bash
composer require sukrugulesi/laravel-ai-helper:dev-main
```

### 3. Packagist (once published)

```bash
composer require sukrugulesi/laravel-ai-helper
```

### Publish Config (optional)

```bash
php artisan vendor:publish --tag=config --provider="Sukrugulesi\\LaravelAiHelper\\AIServiceProvider"
```

## Environment Variables

```
OPENAI_API_KEY=sk-...
OPENAI_BASE_URL=https://api.openai.com
OPENAI_MODEL=gpt-3.5-turbo
```

## Usage

```php
use AI; // or \Sukrugulesi\LaravelAiHelper\Facades\AI;

// Chat completion
$reply = AI::chat([
    ['role' => 'system', 'content' => 'You are a concise assistant'],
    ['role' => 'user', 'content' => 'Explain queues in Laravel in 1 sentence']
]);

// Single prompt completion
$text = AI::complete('Generate a fun package description for a Laravel AI helper.');

// Raw request (if you need full JSON)
$raw = AI::request('POST', '/v1/chat/completions', [
    'model' => 'gpt-3.5-turbo',
    'messages' => [ ['role' => 'user', 'content' => 'Ping?'] ]
]);
```

## Testing

Package ships with PHPUnit + Orchestra Testbench example tests.

```bash
composer install
vendor/bin/phpunit
```

To mock responses, inject a custom Guzzle client (see `tests/AIManagerTest.php`).

## Extending

You can resolve the bound manager from the container to decorate / extend:

```php
$manager = app(\Sukrugulesi\LaravelAiHelper\AIManager::class);
```

Swap HTTP client by re-binding in a service provider or test bootstrap.

## Roadmap / Ideas

- Streaming responses (SSE) helper (AI::stream())
- Embeddings: AI::embeddings([...])
- Images / Audio endpoints
- Function calling / tool invocation support
- Retry + exponential backoff & rate-limit handling
- Laravel HTTP Client driver (use Http:: instead of raw Guzzle)
- Structured output helpers (JSON schema validation)

## Versioning

Pre-1.0: API surface may change slightly. Once stable features land (chat, complete, streaming) we'll tag 1.0.0.

## Security

Never commit your `OPENAI_API_KEY`. Rotate keys if leaked. Submit vulnerabilities via GitHub Issues or security advisory channel.

## License

MIT License (see LICENSE file).

---

Enjoy it? ⭐ the repo and open an issue or PR for improvements.
