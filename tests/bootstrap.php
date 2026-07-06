<?php

// Tests must never touch a real database: force the in-memory SQLite
// connection on every env channel — $_SERVER wins over phpunit.xml's <env>,
// so container env (e.g. compose MySQL) could otherwise leak into tests.
foreach (['DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:', 'DB_URL' => ''] as $name => $value) {
    $_ENV[$name] = $_SERVER[$name] = $value;
    putenv("{$name}={$value}");
}

require __DIR__.'/../vendor/autoload.php';
