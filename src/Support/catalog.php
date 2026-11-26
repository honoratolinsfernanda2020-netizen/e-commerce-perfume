<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
require_once $root . '/config/database.php';
require_once $root . '/src/Repositories/CategoriaRepository.php';
require_once $root . '/src/Repositories/ProdutoRepository.php';
require_once __DIR__ . '/view.php';
require_once __DIR__ . '/money.php';

function catalogConnection(): PDO
{
    return databaseConnection();
}

function catalogUnavailable(RuntimeException $error): void
{
    http_response_code(503);
    $reason = $error instanceof PDOException ? 'SQLSTATE ' . $error->getCode() : $error->getMessage();
    error_log('Maison Rosée: catálogo indisponível. ' . $reason);
}

function catalogSlug(mixed $value): string
{
    return is_string($value) && preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $value) && strlen($value) <= 120
        ? $value
        : '';
}

function catalogSearch(mixed $value): string
{
    $value = is_string($value) ? trim($value) : '';

    return preg_match('/\A.{0,100}\z/us', $value) ? $value : '';
}

function productImageUrl(?string $path): string
{
    return $path !== null && preg_match('~\Aassets/img/produtos/[a-z0-9_.-]+\.(?:jpe?g|png|webp|avif)\z~i', $path)
        ? '/' . $path
        : '';
}
