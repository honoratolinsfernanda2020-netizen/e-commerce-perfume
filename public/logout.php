<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/Auth/auth.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    authStop(405, 'Use o botão Sair para encerrar a sessão.');
}

startStoreSession();
if (!validCsrf($_POST['csrf'] ?? null)) {
    authStop(403, AUTH_CSRF_ERROR);
}

try {
    logoutUser();
} catch (RuntimeException $error) {
    logAuthError($error);
    authStop(503, AUTH_UNAVAILABLE);
}

authRedirect('/login.php');
