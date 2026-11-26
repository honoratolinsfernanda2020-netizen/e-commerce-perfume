<?php

declare(strict_types=1);

require_once __DIR__ . '/checkout.php';
require_once dirname(__DIR__) . '/Services/AdminCatalog.php';

function adminRequest(bool $write = false): PDO
{
    requireAuthenticatedUser(adminOnly: true);
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, $write ? ['GET', 'HEAD', 'POST'] : ['GET', 'HEAD'], true)) {
        header('Allow: ' . ($write ? 'GET, HEAD, POST' : 'GET, HEAD'));
        authStop(405, 'Método não permitido.');
    }
    if ($method === 'POST' && !validCsrf($_POST['csrf'] ?? null)) {
        authStop(403, AUTH_CSRF_ERROR);
    }

    try {
        return databaseConnection();
    } catch (RuntimeException $error) {
        adminUnavailable($error);
    }
}

function adminUnavailable(RuntimeException $error): never
{
    $reason = $error instanceof PDOException ? 'SQLSTATE ' . $error->getCode() : $error->getMessage();
    error_log('Maison Rosée: administração indisponível. ' . $reason);
    authStop(503, 'Não foi possível acessar a administração agora.');
}

function adminFields(array $keys): array
{
    $values = [];
    foreach ($keys as $key) {
        $value = $_POST[$key] ?? '';
        $values[$key] = is_string($value) ? trim($value) : '';
    }

    return $values;
}

function adminId(mixed $input, string $message): int
{
    try {
        return cartPositiveInt($input, $message);
    } catch (DomainException) {
        authStop(404, $message);
    }
}

function adminWrite(callable $operation, string $successPath, string $successMessage, string $formPath, array $values = []): never
{
    $notice = ['error' => false, 'message' => $successMessage, 'values' => []];
    $target = $successPath;
    try {
        $operation();
    } catch (DomainException | PDOException $error) {
        if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) !== 1062) {
            adminUnavailable($error);
        }
        $notice = [
            'error' => true,
            'message' => $error instanceof DomainException ? $error->getMessage() : 'Já existe um registro com esse identificador. Escolha outro nome.',
            'values' => $values,
        ];
        $target = $formPath;
    }
    $_SESSION['admin_notice'] = ['path' => $target] + $notice;
    authRedirect($target);
}

function adminNotice(string $path): ?array
{
    $notice = $_SESSION['admin_notice'] ?? null;
    if (($notice['path'] ?? null) !== $path) {
        return null;
    }
    unset($_SESSION['admin_notice']);

    return $notice;
}
