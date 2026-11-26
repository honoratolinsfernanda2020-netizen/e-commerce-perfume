<?php

declare(strict_types=1);

require __DIR__ . '/checkout.php';

$user = requireAuthenticatedUser();
$orders = [];
$message = '';
try {
    $id = $singleOrder ? cartPositiveInt($_GET['id'] ?? null, 'Pedido não encontrado.') : null;
    $orders = (new PedidoRepository(databaseConnection()))->doUsuario((int) $user['id'], $id);
    if ($singleOrder && $orders === []) {
        throw new DomainException('Pedido não encontrado.');
    }
} catch (DomainException $error) {
    http_response_code(404);
    $message = $error->getMessage();
} catch (RuntimeException $error) {
    $message = purchaseUnavailable($error);
}

$heading = $singleOrder ? 'Detalhes do pedido' : 'Meus pedidos';
$purchasePage = true;
$accountView = 'orders.php';
require dirname(__DIR__) . '/Views/account-layout.php';
