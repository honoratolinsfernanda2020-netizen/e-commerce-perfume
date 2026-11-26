<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
require $root . '/src/Support/admin.php';

$pdo = adminRequest();
try {
    $inventory = (new ProdutoRepository($pdo))->indicadores(AdminCatalog::LOW_STOCK);
    $sales = (new PedidoRepository($pdo))->indicadores();
} catch (RuntimeException $error) {
    adminUnavailable($error);
}

$heading = 'Visão geral';
$adminSection = 'inicio';
$adminView = 'dashboard.php';
require $root . '/src/Views/admin/layout.php';
