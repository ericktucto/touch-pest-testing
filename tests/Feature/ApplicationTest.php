<?php

declare(strict_types=1);

use function Touch\Testing\Pest\app;
use function Touch\Testing\Pest\getJson;

it('gives the application of the test, to change it before the requests', function () {
    app()->route()->get('/added', fn() => ['added' => true]);

    getJson('/added')->assertJsonPath('added', true);
});

it('gives each test its own application', function () {
    // Neither the route of the test above nor the count of the other run are there
    getJson('/added')->assertNotFound();
    getJson('/count')->assertJsonPath('count', 1);
    getJson('/count')->assertJsonPath('count', 2);
})->with(['first run', 'second run']);
