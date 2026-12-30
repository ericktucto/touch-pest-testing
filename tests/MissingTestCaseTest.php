<?php

declare(strict_types=1);

// Outside tests/Feature, so tests/Pest.php does not give these tests the TestCase.

use function Touch\Testing\Pest\app;
use function Touch\Testing\Pest\getJson;
use function Touch\Testing\Pest\post;
use function Touch\Testing\Pest\withToken;

it('says what to add to tests/Pest.php', function (Closure $call) {
    expect($call)->toThrow(
        LogicException::class,
        "In tests/Pest.php, add pest()->extend(Touch\\Testing\\TestCase::class)->in('Feature') with the folder of"
        . ' your tests, or extend your own TestCase that uses Touch\\Testing\\MakesRequests.',
    );
})->with([
    'getJson' => [fn() => getJson('/')],
    'post' => [fn() => post('/')],
    'withToken' => [fn() => withToken('secret')],
    'app' => [fn() => app()],
]);
