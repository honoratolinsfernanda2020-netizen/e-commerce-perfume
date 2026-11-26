<?php

declare(strict_types=1);

require_once __DIR__ . '/catalog.php';
require_once __DIR__ . '/cart.php';
require_once dirname(__DIR__) . '/Auth/auth.php';
require_once dirname(__DIR__) . '/Repositories/PedidoRepository.php';
require_once dirname(__DIR__) . '/Services/CheckoutService.php';

function orderStatusLabel(string $status): string
{
    return match ($status) {
        'confirmado' => 'Confirmado na simulação',
        'cancelado' => 'Cancelado',
        default => 'Pendente',
    };
}

function purchaseUnavailable(RuntimeException $error): string
{
    http_response_code(503);
    $reason = $error instanceof PDOException ? 'SQLSTATE ' . $error->getCode() : $error->getMessage();
    error_log('Maison Rosée: pedidos indisponíveis. ' . $reason);

    return 'Não foi possível acessar os pedidos agora. Tente novamente em instantes.';
}
