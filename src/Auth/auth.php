<?php

declare(strict_types=1);

require_once __DIR__ . '/session.php';
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Repositories/UsuarioRepository.php';

const AUTH_EMAIL_MAX = 254;
const AUTH_NAME_MAX = 120;
const AUTH_PASSWORD_MIN = 8;
const AUTH_PASSWORD_MAX = 72;
const AUTH_PASSWORD_HINT = 'Use ao menos 8 caracteres.';
const AUTH_CSRF_ERROR = 'O formulário expirou. Atualize a página e tente novamente.';
const AUTH_UNAVAILABLE = 'Não foi possível acessar a conta agora. Tente novamente mais tarde.';

function accountRepository(): UsuarioRepository
{
    return new UsuarioRepository(databaseConnection());
}

function authEmail(mixed $value): string
{
    return is_string($value) ? strtolower(trim($value)) : '';
}

function validAuthEmail(string $email): bool
{
    return strlen($email) <= AUTH_EMAIL_MAX && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validAccountName(string $name): bool
{
    return preg_match('/\A[^\p{C}]{2,' . AUTH_NAME_MAX . '}\z/u', $name) === 1;
}

function validPasswordBytes(string $password): bool
{
    return strlen($password) <= AUTH_PASSWORD_MAX && !str_contains($password, "\0");
}

function registrationErrors(string $name, string $email, string $password): array
{
    $errors = [];
    if (!validAccountName($name)) {
        $errors['nome'] = 'Informe um nome entre 2 e ' . AUTH_NAME_MAX . ' caracteres.';
    }
    if (!validAuthEmail($email)) {
        $errors['email'] = 'Informe um e-mail válido.';
    }
    if (!validPasswordBytes($password) || preg_match('/\A.{' . AUTH_PASSWORD_MIN . ',}\z/us', $password) !== 1) {
        $errors['senha'] = AUTH_PASSWORD_HINT;
    }

    return $errors;
}

function authenticate(string $email, string $password): ?array
{
    if (!validAuthEmail($email) || $password === '' || !validPasswordBytes($password)) {
        return null;
    }

    $user = accountRepository()->encontrarPorEmail($email);
    // Custo do PASSWORD_DEFAULT no PHP 8.5 para uma comparação fictícia.
    $hash = $user['password_hash'] ?? '$2y$12$OfzNsssu6Vn08vr2ZtjslOfwIL9cMFQ7ZQlcKvsMs3z9NVw6JpVva';

    return password_verify($password, $hash) ? $user : null;
}

function authRedirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function authStop(int $status, string $message): never
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=UTF-8');
    exit($message);
}

function logAuthError(RuntimeException $error): void
{
    $reason = $error instanceof PDOException ? 'SQLSTATE ' . $error->getCode() : $error->getMessage();
    error_log('Maison Rosée: autenticação indisponível. ' . $reason);
}

function requireAuthenticatedUser(bool $adminOnly = false, bool $checkout = false): array
{
    startStoreSession();
    $loginPath = match (true) {
        $adminOnly => '/login.php?destino=admin',
        $checkout => '/login.php?destino=checkout',
        default => '/login.php',
    };
    $session = authUser();
    if ($session === null) {
        authRedirect($loginPath);
    }

    try {
        $user = accountRepository()->encontrarPorId($session['id']);
        if ($user === null) {
            logoutUser();
            authRedirect($loginPath);
        }
    } catch (RuntimeException $error) {
        logAuthError($error);
        authStop(503, AUTH_UNAVAILABLE);
    }

    rememberUser($user);
    if ($adminOnly && $user['perfil'] !== 'admin') {
        authStop(403, 'Esta área exige o perfil de administrador.');
    }

    return $user;
}
