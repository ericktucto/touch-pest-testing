# touch-pest-testing

Test a [Touch](https://github.com/ericktucto/touch) application with [Pest](https://pestphp.com), without a server:
send a request to the application and assert the response.

```php
use function Touch\Testing\Pest\{postJson, getJson};

it('creates a user', function () {
    postJson('/users', ['email' => 'ana@example.com'])
        ->assertCreated()
        ->assertJsonPath('email', 'ana@example.com');
});

it('asks for a token', function () {
    getJson('/me')->assertUnauthorized();
});
```

## Installation

It needs PHP 8.4, Touch 1.12 or later, and Pest 4 or 5.

```bash
composer require --dev ericktucto/touch-pest-testing
```

Then give your tests the `TestCase` in `tests/Pest.php`:

```php
pest()->extend(Touch\Testing\TestCase::class)->in('Feature');
```

If your project has its own base `TestCase` that uses the `Touch\Testing\MakesRequests` trait, extend that one.

## Functions

Import the ones you use with `use function`, as above.

| Function                                                 | Does                                                |
|----------------------------------------------------------|-----------------------------------------------------|
| `get($uri, $headers)`                                    | sends a `GET`                                       |
| `post()`, `put()`, `patch()`, `delete()`                 | send a form: `($uri, $data, $headers)`              |
| `getJson($uri, $headers)`                                | sends a `GET` that asks for JSON                    |
| `postJson()`, `putJson()`, `patchJson()`, `deleteJson()` | send a JSON body: `($uri, $data, $headers)`         |
| `send($request)`                                         | sends a PSR-7 server request made by hand, as it is |
| `withHeaders($headers)`, `withHeader($name, $value)`     | add headers to the requests that follow             |
| `withToken($token, $type)`                               | adds `Authorization: Bearer <token>`                |
| `withCookie($name, $value)`                              | adds a cookie                                       |
| `app()`                                                  | gives the application of the test                   |

The `with*()` functions are chained with a request:

```php
use function Touch\Testing\Pest\withToken;

it('shows the profile', function () {
    withToken('secret')->getJson('/me')->assertOk();
});
```

## Everything else

These functions call the methods of [touch-phpunit-testing](https://github.com/ericktucto/touch-phpunit-testing), which
this package installs. Its README explains the assertions, the files, the application and its `bootstrap/app.php`, and
the settings recommended for `phpunit.xml`.

## Versioning

While the version is `0.x`, the API may change between minor versions. `1.0.0` comes once it has been used in a real
project.

## License

[MIT](LICENSE.md)
