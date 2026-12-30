<?php

declare(strict_types=1);

use PHPUnit\Framework\ExpectationFailedException;
use Touch\Http\Request;
use Touch\Testing\TestFile;

use function Touch\Testing\Pest\delete;
use function Touch\Testing\Pest\deleteJson;
use function Touch\Testing\Pest\get;
use function Touch\Testing\Pest\getJson;
use function Touch\Testing\Pest\patch;
use function Touch\Testing\Pest\patchJson;
use function Touch\Testing\Pest\post;
use function Touch\Testing\Pest\postJson;
use function Touch\Testing\Pest\put;
use function Touch\Testing\Pest\putJson;
use function Touch\Testing\Pest\send;

it('sends a GET', function () {
    get('/echo?page=2', ['X-Name' => 'ana'])
        ->assertOk()
        ->assertJsonPath('method', 'GET')
        ->assertJsonPath('uri', 'http://localhost/echo?page=2')
        ->assertJsonPath('headers.x-name.0', 'ana');
});

it('sends a GET that asks for JSON', function () {
    getJson('/echo', ['X-Name' => 'ana'])
        ->assertOk()
        ->assertJsonPath('method', 'GET')
        ->assertJsonPath('headers.accept.0', 'application/json')
        ->assertJsonPath('headers.x-name.0', 'ana');
});

it('sends a form', function (Closure $request, string $method) {
    $request('/echo', ['name' => 'ana', 'age' => 30], ['X-Name' => 'ana'])
        ->assertOk()
        ->assertJsonPath('method', $method)
        ->assertJsonPath('body', ['name' => 'ana', 'age' => '30'])
        ->assertJsonPath('headers.content-type.0', 'application/x-www-form-urlencoded')
        ->assertJsonPath('headers.x-name.0', 'ana');
})->with([
    'post' => [post(...), 'POST'],
    'put' => [put(...), 'PUT'],
    'patch' => [patch(...), 'PATCH'],
    'delete' => [delete(...), 'DELETE'],
]);

it('sends JSON', function (Closure $request, string $method) {
    $request('/echo', ['name' => 'ana', 'age' => 30], ['X-Name' => 'ana'])
        ->assertOk()
        ->assertJsonPath('method', $method)
        ->assertJsonPath('body', ['name' => 'ana', 'age' => 30])
        ->assertJsonPath('headers.content-type.0', 'application/json')
        ->assertJsonPath('headers.x-name.0', 'ana');
})->with([
    'postJson' => [postJson(...), 'POST'],
    'putJson' => [putJson(...), 'PUT'],
    'patchJson' => [patchJson(...), 'PATCH'],
    'deleteJson' => [deleteJson(...), 'DELETE'],
]);

it('sends a request with the URI only', function (Closure $request, string $method) {
    $request('/echo')
        ->assertOk()
        ->assertJsonPath('method', $method);
})->with([
    'get' => [get(...), 'GET'],
    'post' => [post(...), 'POST'],
    'put' => [put(...), 'PUT'],
    'patch' => [patch(...), 'PATCH'],
    'delete' => [delete(...), 'DELETE'],
    'getJson' => [getJson(...), 'GET'],
    'postJson' => [postJson(...), 'POST'],
    'putJson' => [putJson(...), 'PUT'],
    'patchJson' => [patchJson(...), 'PATCH'],
    'deleteJson' => [deleteJson(...), 'DELETE'],
]);

it('sends a file in a form', function () {
    post('/echo', ['photo' => TestFile::png('ana.png')])
        ->assertOk()
        ->assertJsonPath('files.photo', 'ana.png');
});

it('sends a request made by hand', function () {
    send(new Request('PUT', 'http://example.com/echo'))
        ->assertOk()
        ->assertJsonPath('method', 'PUT')
        ->assertJsonPath('uri', 'http://example.com/echo');
});

it('fails when an assertion does not hold', function () {
    expect(fn() => getJson('/nothing')->assertOk())->toThrow(ExpectationFailedException::class);
});
