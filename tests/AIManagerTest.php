<?php

use Orchestra\Testbench\TestCase;
use Sukrugulesi\LaravelAiHelper\AIServiceProvider;
use Sukrugulesi\LaravelAiHelper\Facades\AI;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Client;
use Sukrugulesi\LaravelAiHelper\AIManager;

class AIManagerTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [AIServiceProvider::class];
    }

    protected function defineEnvironment($app)
    {
        $app['config']->set('ai.openai.api_key', 'test');
        $app['config']->set('ai.openai.base_url', 'https://api.openai.com');
        $app['config']->set('ai.openai.default_model', 'gpt-test');
    }

    public function test_chat_returns_message_content()
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'choices' => [
                    ['message' => ['content' => 'Hello user!']]
                ]
            ]))
        ]);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack, 'base_uri' => 'https://api.openai.com']);

        $manager = new AIManager('key','https://api.openai.com','gpt-test',$client);
        $this->app->instance(AIManager::class, $manager);

        $content = AI::chat([
            ['role' => 'user', 'content' => 'Hi']
        ]);

        $this->assertEquals('Hello user!', $content);
    }

    public function test_complete_returns_text()
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'choices' => [
                    ['text' => 'Completion text']
                ]
            ]))
        ]);
        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack, 'base_uri' => 'https://api.openai.com']);

        $manager = new AIManager('key','https://api.openai.com','gpt-test',$client);
        $this->app->instance(AIManager::class, $manager);

        $text = AI::complete('Prompt');

        $this->assertEquals('Completion text', $text);
    }
}
