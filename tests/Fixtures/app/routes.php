<?php

declare(strict_types=1);

use Psr\Http\Message\UploadedFileInterface;
use Touch\Application;
use Touch\Http\Request;
use Touch\Testing\Pest\Tests\Fixtures\Counter;

return static function (Application $app): void {
    $router = $app->route();

    // Answers with what the route received
    $received = static fn(Request $request): array => [
        'method' => $request->getMethod(),
        'uri' => (string) $request->getUri(),
        'body' => $request->body(),
        'files' => array_map(
            static fn(UploadedFileInterface $file): ?string => $file->getClientFilename(),
            $request->getUploadedFiles(),
        ),
        'headers' => array_change_key_case($request->getHeaders()),
        'cookies' => $request->getCookieParams(),
    ];
    foreach (['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
        $router->map($method, '/echo', $received);
    }

    $router->get('/count', fn() => ['count' => ++$app->getContainer()->get(Counter::class)->count]);
};
