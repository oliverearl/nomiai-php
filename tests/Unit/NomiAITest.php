<?php

declare(strict_types=1);

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Nomiai\PhpSdk\NomiAI;

it('can return its token', function (): void {
    $token = $this->faker->uuid();
    $nomi = new NomiAI($token);

    expect($nomi->token())->toEqual($token);
});

it('can return its endpoint', function (): void {
    $nomi = new NomiAI($this->faker->uuid());

    expect($nomi->endpoint())->toEqual(NomiAI::DEFAULT_ENDPOINT);
});

it('retains the endpoint path and API version when building a request', function (
    string $endpoint,
    string $apiVersion,
    string $expectedUri,
): void {
    $nomi = new NomiAI($this->faker->uuid(), endpoint: $endpoint, apiVersion: $apiVersion);
    $client = (new ReflectionProperty(NomiAI::class, 'client'))->getValue($nomi);
    $mock = new MockHandler([new Response(200, [], '{"nomis":[]}')]);
    $client->getConfig('handler')->setHandler($mock);

    $nomi->getNomis();

    expect((string) $mock->getLastRequest()->getUri())->toBe($expectedUri);
})->with([
    'default API' => [NomiAI::DEFAULT_ENDPOINT, NomiAI::DEFAULT_API_VERSION, 'https://api.nomi.ai/v1/nomis'],
    'custom endpoint and version' => ['https://proxy.example/nomi/', 'v2', 'https://proxy.example/nomi/v2/nomis'],
]);

it('will throw an exception if an empty token is provided', function (): void {
    new Nomiai('');
})->throws(InvalidArgumentException::class);
