<?php

declare(strict_types=1);

use function Touch\Testing\Pest\getJson;

describe('a group', function () {
    getJson('/echo');
});
