<?php

namespace Sukrugulesi\LaravelAiHelper;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class AIManager
{
    protected string $apiKey;
    protected string $baseUrl;
    protected string $model;
    protected Client $http;

    public function __construct(string $apiKey, string $baseUrl, string $model, ?Client $httpClient = null)
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->model = $model;
        $this->http = $httpClient ?: new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'http_errors' => false,
            'timeout' => 30,
        ]);
    }

    /**
     * Simple Chat Completion (gpt-3.5 / gpt-4 style) with messages array
     * @param array<int, array{role:string, content:string}> $messages
     */
    public function chat(array $messages, ?string $model = null, array $options = []): string
    {
        $endpoint = '/v1/chat/completions';
        $payload = array_merge([
            'model' => $model ?: $this->model,
            'messages' => $messages,
        ], $options);

        $response = $this->request('POST', $endpoint, $payload);

        return $response['choices'][0]['message']['content'] ?? '';
    }

    /**
     * Legacy style completion with a single prompt string
     */
    public function complete(string $prompt, ?string $model = null, array $options = []): string
    {
        $endpoint = '/v1/completions';
        $payload = array_merge([
            'model' => $model ?: $this->model,
            'prompt' => $prompt,
            'max_tokens' => $options['max_tokens'] ?? 256,
        ], $options);

        $response = $this->request('POST', $endpoint, $payload);
        return $response['choices'][0]['text'] ?? '';
    }

    /**
     * Raw request helper returning decoded JSON
     * @return array<string,mixed>
     */
    public function request(string $method, string $uri, array $json = []): array
    {
        try {
            $res = $this->http->request($method, $uri, [
                'json' => $json,
            ]);
            $body = (string) $res->getBody();
            $decoded = json_decode($body, true);
            if (!is_array($decoded)) {
                return ['error' => 'invalid_json', 'raw' => $body];
            }
            return $decoded;
        } catch (GuzzleException $e) {
            return ['error' => 'http_exception', 'message' => $e->getMessage()];
        }
    }
}
