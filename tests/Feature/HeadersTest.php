<?php

declare(strict_types=1);

use function Touch\Testing\Pest\getJson;
use function Touch\Testing\Pest\withCookie;
use function Touch\Testing\Pest\withHeader;
use function Touch\Testing\Pest\withHeaders;
use function Touch\Testing\Pest\withToken;

it('chains a request after the headers', function () {
    withHeaders(['X-Name' => 'ana'])
        ->getJson('/echo')
        ->assertJsonPath('headers.x-name.0', 'ana');
});

it('chains a request after one header', function () {
    withHeader('Accept-Language', 'es')
        ->getJson('/echo')
        ->assertJsonPath('headers.accept-language.0', 'es');
});

it('chains a request after a token', function () {
    withToken('secret')
        ->getJson('/echo')
        ->assertJsonPath('headers.authorization.0', 'Bearer secret');

    withToken('secret', 'Token')
        ->getJson('/echo')
        ->assertJsonPath('headers.authorization.0', 'Token secret');
});

it('chains a request after a cookie', function () {
    withCookie('theme', 'dark')
        ->getJson('/echo')
        ->assertJsonPath('cookies.theme', 'dark');
});

it('keeps them for the requests that follow in the test', function () {
    withToken('secret');
    withCookie('theme', 'dark');

    getJson('/echo')
        ->assertJsonPath('headers.authorization.0', 'Bearer secret')
        ->assertJsonPath('cookies.theme', 'dark');
});
