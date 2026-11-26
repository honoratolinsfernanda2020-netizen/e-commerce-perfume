<?php

declare(strict_types=1);

function databaseConnection(): PDO
{
    $config = require __DIR__ . '/bootstrap.php';

    return connectDatabase($config['database']);
}

function connectDatabase(array $settings): PDO
{
    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException('A extensão pdo_mysql precisa estar habilitada.');
    }

    $port = filter_var($settings['port'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
    if ($port === false || !preg_match('/\A[a-z0-9.:-]+\z/i', $settings['host'])) {
        throw new RuntimeException('Confira DB_HOST e DB_PORT na configuração local.');
    }
    if (!preg_match('/\A[a-z0-9_-]{1,64}\z/i', $settings['name']) || trim($settings['user']) === '') {
        throw new RuntimeException('Preencha DB_NAME e DB_USER na configuração local.');
    }

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $settings['host'], $port, $settings['name']);

    return new PDO($dsn, $settings['user'], $settings['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 3,
        Pdo\Mysql::ATTR_MULTI_STATEMENTS => false,
    ]);
}
