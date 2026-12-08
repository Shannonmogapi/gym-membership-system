<?php

declare(strict_types=1);

function create_database_connection(): PDO
{
    $configPath = dirname(__DIR__) . '/config.local.php';

    if (!is_file($configPath)) {
        throw new RuntimeException(
            'Database configuration is missing. Copy config.example.php to config.local.php and set the connection values.'
        );
    }

    $config = require $configPath;
    $database = is_array($config) ? ($config['database'] ?? null) : null;

    if (!is_array($database)
        || !isset($database['host'], $database['port'], $database['name'], $database['username'])
        || !array_key_exists('password', $database)
    ) {
        throw new RuntimeException('The database settings in config.local.php are incomplete.');
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $database['host'],
        $database['port'],
        $database['name']
    );

    return new PDO($dsn, $database['username'], $database['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function database_connection_or_error_page(): PDO
{
    try {
        return create_database_connection();
    } catch (RuntimeException $exception) {
        error_log($exception->getMessage());
        http_response_code(500);
        $message = 'Database setup is incomplete. Copy config.example.php to config.local.php and check its settings.';
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        http_response_code(503);
        $message = 'The database is unavailable. Start MySQL in XAMPP and check the database settings.';
    }

    echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Database unavailable</title>';
    echo '<body><h1>Database unavailable</h1><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p></body></html>';
    exit;
}

function show_database_query_error(PDOException $exception): void
{
    error_log($exception->getMessage());
    http_response_code(503);
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Database error</title>';
    echo '<body><h1>Could not load this page</h1><p>Check that the MySQL server is running and the project schema has been imported.</p></body></html>';
    exit;
}