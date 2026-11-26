<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/src/Auth/auth.php';

echo 'Nome do administrador: ';
$name = trim((string) fgets(STDIN));
echo 'E-mail do administrador: ';
$email = authEmail(fgets(STDIN));
$password = bin2hex(random_bytes(18));
$errors = registrationErrors($name, $email, $password);
if ($errors !== []) {
    fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL);
    exit(1);
}

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (!accountRepository()->criarAdministrador($name, $email, $hash)) {
        fwrite(STDERR, 'Este e-mail já está cadastrado.' . PHP_EOL);
        exit(1);
    }
} catch (RuntimeException $error) {
    logAuthError($error);
    fwrite(STDERR, AUTH_UNAVAILABLE . PHP_EOL);
    exit(1);
}

echo 'Administrador criado. Guarde a senha gerada em local seguro.' . PHP_EOL;
echo 'Senha: ' . $password . PHP_EOL;
