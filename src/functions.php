<?php

/**
 * The requests of Touch\Testing\MakesRequests as functions, for the tests written with Pest. Each one calls the
 * method of the same name of the running test.
 */

declare(strict_types=1);

namespace Touch\Testing\Pest;

use LogicException;
use Pest\Support\HigherOrderTapProxy;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;
use Psr\Http\Message\ServerRequestInterface;
use Touch\Application;
use Touch\Testing\TestCase;
use Touch\Testing\TestResponse;

/** @param array<string, string|list<string>> $headers */
function get(string $uri, array $headers = []): TestResponse
{
    return currentTest()->get($uri, $headers);
}

/** @param array<string, string|list<string>> $headers */
function getJson(string $uri, array $headers = []): TestResponse
{
    return currentTest()->getJson($uri, $headers);
}

/**
 * @param array<array-key, mixed> $data
 * @param array<string, string|list<string>> $headers
 */
function post(string $uri, array $data = [], array $headers = []): TestResponse
{
    return currentTest()->post($uri, $data, $headers);
}

/**
 * @param array<array-key, mixed> $data
 * @param array<string, string|list<string>> $headers
 */
function postJson(string $uri, array $data = [], array $headers = []): TestResponse
{
    return currentTest()->postJson($uri, $data, $headers);
}

/**
 * @param array<array-key, mixed> $data
 * @param array<string, string|list<string>> $headers
 */
function put(string $uri, array $data = [], array $headers = []): TestResponse
{
    return currentTest()->put($uri, $data, $headers);
}

/**
 * @param array<array-key, mixed> $data
 * @param array<string, string|list<string>> $headers
 */
function putJson(string $uri, array $data = [], array $headers = []): TestResponse
{
    return currentTest()->putJson($uri, $data, $headers);
}

/**
 * @param array<array-key, mixed> $data
 * @param array<string, string|list<string>> $headers
 */
function patch(string $uri, array $data = [], array $headers = []): TestResponse
{
    return currentTest()->patch($uri, $data, $headers);
}

/**
 * @param array<array-key, mixed> $data
 * @param array<string, string|list<string>> $headers
 */
function patchJson(string $uri, array $data = [], array $headers = []): TestResponse
{
    return currentTest()->patchJson($uri, $data, $headers);
}

/**
 * @param array<array-key, mixed> $data
 * @param array<string, string|list<string>> $headers
 */
function delete(string $uri, array $data = [], array $headers = []): TestResponse
{
    return currentTest()->delete($uri, $data, $headers);
}

/**
 * @param array<array-key, mixed> $data
 * @param array<string, string|list<string>> $headers
 */
function deleteJson(string $uri, array $data = [], array $headers = []): TestResponse
{
    return currentTest()->deleteJson($uri, $data, $headers);
}

/** Sends a request made by hand, as it is. */
function send(ServerRequestInterface $request): TestResponse
{
    return currentTest()->send($request);
}

/**
 * @param array<string, string|list<string>> $headers
 * @return TestCase the running test, to chain a request: your own TestCase with MakesRequests has the same methods
 */
function withHeaders(array $headers): PHPUnitTestCase
{
    return currentTest()->withHeaders($headers);
}

/**
 * @param string|list<string> $value
 * @return TestCase the running test, to chain a request: your own TestCase with MakesRequests has the same methods
 */
function withHeader(string $name, string|array $value): PHPUnitTestCase
{
    return currentTest()->withHeader($name, $value);
}

/**
 * @return TestCase the running test, to chain a request: your own TestCase with MakesRequests has the same methods
 */
function withToken(string $token, string $type = 'Bearer'): PHPUnitTestCase
{
    return currentTest()->withToken($token, $type);
}

/**
 * @return TestCase the running test, to chain a request: your own TestCase with MakesRequests has the same methods
 */
function withCookie(string $name, string $value): PHPUnitTestCase
{
    return currentTest()->withCookie($name, $value);
}

/** The application of the running test. */
function app(): Application
{
    return currentTest()->app();
}

/**
 * The running test, which has to use MakesRequests.
 *
 * The functions call it directly, not through test(): Pest would report an exception as thrown in this file.
 *
 * @internal
 *
 * @return TestCase or your own TestCase that uses the trait, which cannot be written as a type
 */
function currentTest(): PHPUnitTestCase
{
    $proxy = test();
    // Outside a running test, as while the file loads or in describe(), test() declares a test instead
    if (!$proxy instanceof HigherOrderTapProxy) {
        throw new LogicException(
            'Call this function inside a test: in it(), test() or a hook like beforeEach(), '
            . 'not while the file loads or in describe().',
        );
    }

    /** @var TestCase $test */
    $test = $proxy->target;
    if (!method_exists($test, 'postJson')) {
        throw new LogicException(
            "This test cannot send requests. In tests/Pest.php, add pest()->extend(Touch\\Testing\\TestCase::class)"
            . "->in('Feature') with the folder of your tests, or extend your own TestCase that uses "
            . 'Touch\\Testing\\MakesRequests.',
        );
    }

    return $test;
}
