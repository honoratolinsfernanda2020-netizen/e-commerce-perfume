<?php

declare(strict_types=1);

function startStoreSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = strtolower((string) ($_SERVER['HTTPS'] ?? ''));
    session_name('MRSESSID');
    $started = session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'use_trans_sid' => 0,
        'cookie_lifetime' => 0,
        'cookie_path' => '/',
        'cookie_domain' => '',
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !in_array($https, ['', 'off', '0'], true),
        'cache_limiter' => 'nocache',
    ]);
    if (!$started) {
        throw new RuntimeException('Não foi possível iniciar a sessão.');
    }
}

function authUser(): ?array
{
    return $_SESSION['auth'] ?? null;
}

function rememberUser(array $user): void
{
    $_SESSION['auth'] = ['id' => (int) $user['id'], 'perfil' => $user['perfil']];
}

function loginUser(array $user): void
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Não foi possível renovar a sessão.');
    }

    unset($_SESSION['csrf'], $_SESSION['registration_notice']);
    rememberUser($user);
}

function logoutUser(): void
{
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    unset($cookie['lifetime']);
    setcookie(session_name(), '', ['expires' => time() - 3600] + $cookie);
    if (!session_destroy()) {
        throw new RuntimeException('Não foi possível encerrar a sessão.');
    }
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function validCsrf(mixed $token): bool
{
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
