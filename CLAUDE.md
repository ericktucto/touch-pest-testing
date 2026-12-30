# touch-pest-testing

## Dirección del proyecto
- Paquete de [Touch](https://github.com/ericktucto/touch): las funciones de Pest para probar una aplicación sin
  servidor. Solo llaman a los métodos de `touch-phpunit-testing`, donde está todo lo demás.
- Lo primero es la legibilidad, tanto de los tests que lo usan como del código del paquete.
- Objetivo, decisiones y pendientes: `TODO.md`. Al completar una tarea, márcala ahí.

## Comandos
- Todo (lo mismo que exige la CI): `composer check`
- Tests (Pest): `composer test` · phpcs: `composer lint:php` · formato: `composer cs:check` / `composer fix:php` ·
  psalm: `composer analyse`
- La CI prueba también Pest 4: `composer update --with="pestphp/pest:^4.0" --with-all-dependencies`.
- Publicar versión: `composer release -- vX.Y.Z` (valida, crea el tag anotado y hace push; Packagist se actualiza
  solo desde GitHub). Nunca sin confirmación del usuario.
- php-cs-fixer (PER-CS) es la fuente de verdad del formato; phpcs.xml excluye los sniffs de PSR-12 que lo contradicen.
