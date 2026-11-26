<?php
require_once dirname(__DIR__) . '/Support/view.php';
if ($storefront ?? false) {
    require_once dirname(__DIR__) . '/Auth/session.php';
    require_once dirname(__DIR__) . '/Support/cart.php';
    startStoreSession();
    $account = authUser();
    $cartCount = CartService::count($_SESSION['cart'] ?? []);
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($title) ?></title>
    <link rel="icon" href="/assets/img/flor.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/tokens.css">
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/layout.css">
    <?php if ($useComponentStyles ?? false): ?>
        <link rel="stylesheet" href="/assets/css/components.css">
    <?php endif; ?>
    <?php if ($storefront ?? false): ?>
        <script type="module" src="/assets/js/app.js"></script>
    <?php endif; ?>
</head>
