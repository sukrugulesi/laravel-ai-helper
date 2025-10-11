# Laravel AI Helper

Basit bir OpenAI sarmalayıcı (wrapper). `AI::chat()` ve `AI::complete()` metodlarını sağlar.

## Kurulum (Local Paket)

1. Klasörü `packages/laravel-ai-helper` altında oluşturduğunuzu varsayıyoruz.
2. Ana `composer.json` dosyanıza (proje kökü) path repository ekleyin (örnek):

```json
"repositories": [
  { "type": "path", "url": "packages/laravel-ai-helper" }
],
"require": {
  "sukrugulesi/laravel-ai-helper": "*"
}
```
3. `composer update sukrugulesi/laravel-ai-helper` çalıştırın.
4. İsterseniz config yayınlama: `php artisan vendor:publish --tag=config --provider="Sukrugulesi\\LaravelAiHelper\\AIServiceProvider"`

## Ortam Değişkenleri

```
OPENAI_API_KEY=sk-...
OPENAI_BASE_URL=https://api.openai.com
OPENAI_MODEL=gpt-3.5-turbo
```

## Kullanım

```php
use AI; // ya da \Sukrugulesi\LaravelAiHelper\Facades\AI;

// Chat
$response = AI::chat([
    ['role' => 'system', 'content' => 'You are a helpful assistant'],
    ['role' => 'user', 'content' => 'Merhaba, nasılsın?']
]);

// Completion
$text = AI::complete('Laravel nedir?');
```

## Geliştirme / Test

```bash
composer install
vendor/bin/phpunit
```

Test için HTTP çağrılarını sahtelemek isterseniz Guzzle mock handler ekleyebilirsiniz (gelecek sürümde eklenecek).

## Lisans

MIT
