# TODO de touch-pest-testing

## Objetivo

`touch-pest-testing` prueba una aplicación de [Touch](https://github.com/ericktucto/touch) con Pest, sin servidor.
Todo lo que hace está en `touch-phpunit-testing`, que este paquete requiere: aquí solo están las funciones de Pest.

Lo primero es que se lea fácil, tanto un test que lo usa como el código del paquete.

## Ahora

### `v0.1.0`: la primera versión

**Por qué.** El 2026-12-30 el autor decidió que, con Pest, se escriben funciones como `postJson()` que devuelven la
misma respuesta que en PHPUnit, con los mismos `assert`, sin `expect()` aparte. Así hay una sola API que aprender.
Las decisiones están en el `TODO.md` de Touch, en "En proyectos aparte", y el plan de lo compartido, en el de
`touch-phpunit-testing`.

**Objetivo:** que un test se escriba así:

```php
use function Touch\Testing\Pest\postJson;

it('creates a user', function () {
    postJson('/users', ['email' => 'ana@example.com'])
        ->assertCreated()
        ->assertJsonPath('email', 'ana@example.com');
});
```

**Terminado cuando:** funcione con tests de punta a punta escritos con Pest, contra una aplicación de Touch de verdad;
funcione con Pest 4 y 5; `composer check` esté en verde, también en la CI; y esté publicado en Packagist.

#### Decisiones

1. **Solo funciones, en `Touch\Testing\Pest`**, que llaman al método del mismo nombre del test en curso,
   `test()->postJson(...)`:
   - `get`, `getJson`, `post`, `postJson`, `put`, `putJson`, `patch`, `patchJson`, `delete`, `deleteJson` y `send`,
     que devuelven la `TestResponse` de `touch-phpunit-testing`;
   - `withHeaders`, `withHeader`, `withToken` y `withCookie`, que devuelven el test, para seguir con una petición:
     `withToken('abc')->getJson('/me')`;
   - `app`, la aplicación del test.
   Van en un espacio de nombres para no chocar con otras funciones globales, como las de `pest-plugin-laravel`, y se
   importan con `use function`.
2. **El test usa el `TestCase` de `touch-phpunit-testing`**, o uno propio con `MakesRequests`. Se dice en
   `tests/Pest.php`: `pest()->extend(Touch\Testing\TestCase::class)->in('Feature');`. Si falta, la función lanza un
   error que dice qué línea añadir, en lugar de "método no definido".
3. **Los `assert`, la aplicación, `bootstrap/app.php` y las recomendaciones de `phpunit.xml` no se repiten.** El
   README muestra lo propio de Pest y enlaza al README de `touch-phpunit-testing` para todo lo demás.
4. **Dependencias:**
   - `php ^8.4`;
   - `ericktucto/touch-phpunit-testing ^0.1`;
   - `pestphp/pest ^4.0 || ^5.0`. Pest 4 usa PHPUnit 12 y Pest 5 usa PHPUnit 13, las dos versiones que soporta
     `touch-phpunit-testing`.
   La CI prueba Pest 5 y Pest 4.
   Hasta que `touch-phpunit-testing` esté en Packagist, se desarrolla con un repositorio `path` a la carpeta de al
   lado. Se quita antes de publicar.
5. **El repositorio, como el de `touch-phpunit-testing`:**
   - el README en inglés y el `TODO.md` en español;
   - la licencia MIT;
   - phpcs, php-cs-fixer (PER-CS), psalm (nivel 3) y `composer check`;
   - la CI y `scripts/release.sh`;
   - `.gitattributes`.
   Los tests del paquete están escritos con Pest.
6. **Versión `v0.1.0`**: antes de la 1.0, la API todavía puede cambiar.

#### Decidido al implementar y en la revisión

- **Las funciones llaman al test que está en `test()->target`, no a `test()->postJson()` directamente.** Si pasan por
  `test()`, Pest cambia el archivo y la línea de una excepción a los de la llamada, y la traza ya no muestra dónde se
  lanzó. El precio es usar una propiedad pública de una clase `@internal` de Pest. `target` es igual en Pest 4 y 5,
  y la CI prueba los dos, así que si cambia, se nota.
- **Hay dos errores distintos con mensaje propio:**
  - una función llamada fuera de un test (al cargar el archivo o en `describe()`), donde `test()` no es el test en
    curso;
  - un test que no usa `MakesRequests`. Ahí el mensaje dice qué línea poner en `tests/Pest.php`, o que vale un
    `TestCase` propio con el trait.
  Se reconoce el trait con `method_exists()`, que también cubre las clases padre.
- **`require` declara lo que el código usa directamente:** Touch, `psr/http-message` y PHPUnit, además de
  `touch-phpunit-testing`. Así no depende de lo que ese paquete requiera.
- **Los tests del paquete no prueban la aplicación por defecto** (`bootstrap/app.php` del proyecto). En ellos, el
  proyecto raíz es este paquete, y eso ya lo prueba `touch-phpunit-testing`. En la revisión se comprobó a mano con
  un proyecto de prueba, y funciona.

#### Pasos

- [x] 1. El repositorio, las funciones, sus tests y el README.
- [x] 2. Quitar el repositorio `path` cuando `touch-phpunit-testing` `v0.1.0` esté en Packagist, y publicar `v0.1.0`
      (el autor crea el repositorio en GitHub y el paquete en Packagist).
      Publicada en Packagist como `v0.1.0`, con `touch-phpunit-testing` `v0.1.0` desde Packagist.
