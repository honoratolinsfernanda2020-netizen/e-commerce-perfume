<?php

declare(strict_types=1);

require __DIR__ . '/admin.php';
$pdo = adminRequest();
$id = $adminDetail ? adminId($_GET['id'] ?? null, 'Pedido não encontrado.') : null;
try {
    $orders = (new PedidoRepository($pdo))->paraAdmin($id);
} catch (RuntimeException $error) {
    adminUnavailable($error);
}
if ($adminDetail && $orders === []) {
    authStop(404, 'Pedido não encontrado.');
}
$heading = $adminDetail ? 'Detalhes do pedido' : 'Pedidos simulados';
$adminSection = 'pedidos';
$adminView = 'orders.php';
require dirname(__DIR__) . '/Views/admin/layout.php';
