<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/Auth/auth.php';

$user = requireAuthenticatedUser();
$heading = 'Minha conta';
$accountView = 'account.php';
require dirname(__DIR__) . '/src/Views/account-layout.php';
