<?php

declare(strict_types=1);

// The call stops Pest while it loads the file, so each case runs in a Pest of its own.

it('says to call the function inside a test', function (string $file) {
    $root = dirname(__DIR__);
    $command = [PHP_BINARY, "{$root}/vendor/bin/pest", "{$root}/tests/Fixtures/outside-a-test/{$file}"];

    exec(implode(' ', array_map(escapeshellarg(...), $command)) . ' 2>&1', $output, $exitCode);

    expect($exitCode)->not->toBe(0)
        ->and(implode("\n", $output))->toContain(
            'Call this function inside a test: in it(), test() or a hook like beforeEach(), '
            . 'not while the file loads or in describe().',
        );
})->with(['while-the-file-loads.php', 'in-describe.php']);
