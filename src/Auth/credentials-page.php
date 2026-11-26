<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if (!empty($_SERVER['PATH_INFO'])) {
    authStop(404, 'Página não encontrada.');
}

startStoreSession();
$requestedDestination = $_POST['destino'] ?? $_GET['destino'] ?? null;
$destination = match (true) {
    $requestedDestination === 'checkout' => 'checkout',
    !$register && $requestedDestination === 'admin' => 'admin',
    default => '',
};
$returnPath = static fn (array $current): string => match (true) {
    $destination === 'checkout' => '/checkout.php',
    $destination === 'admin' && $current['perfil'] === 'admin' => '/admin/',
    default => '/conta.php',
};
$session = authUser();
if ($session !== null) {
    authRedirect($returnPath($session));
}

$name = $email = $formError = '';
$errors = [];
$notice = '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'POST') {
    if (!validCsrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $formError = AUTH_CSRF_ERROR;
    } else {
        $name = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
        $email = authEmail($_POST['email'] ?? null);
        $password = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

        try {
            if ($register) {
                $errors = registrationErrors($name, $email, $password);
                if ($errors === []) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    if (accountRepository()->cadastrarCliente($name, $email, $hash)) {
                        $_SESSION['registration_notice'] = true;
                        authRedirect('/login.php' . ($destination === 'checkout' ? '?destino=checkout' : ''));
                    }
                    $errors['email'] = 'Este e-mail já está cadastrado.';
                }
                http_response_code(422);
                $formError = 'Confira os campos indicados.';
            } else {
                $user = authenticate($email, $password);
                if ($user !== null) {
                    loginUser($user);
                    authRedirect($returnPath($user));
                }
                http_response_code(401);
                $formError = 'E-mail ou senha inválidos.';
            }
        } catch (RuntimeException $error) {
            logAuthError($error);
            http_response_code(503);
            $formError = AUTH_UNAVAILABLE;
        }
    }
} elseif ($method === 'GET' && !$register && !empty($_SESSION['registration_notice'])) {
    unset($_SESSION['registration_notice']);
    $notice = 'Cadastro concluído. Entre com seu e-mail e sua senha.';
}

$formPath = $register ? '/cadastro.php' : '/login.php';
$heading = $register ? 'Criar conta' : 'Entrar';
$accountView = 'auth-form.php';
require dirname(__DIR__) . '/Views/account-layout.php';
