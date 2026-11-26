<?php

declare(strict_types=1);

if (!empty($_SERVER['PATH_INFO'])) {
    http_response_code(404);
    exit('Página não encontrada.');
}

$root = dirname(__DIR__);
$views = $root . '/src/Views';
require $root . '/src/Support/catalog.php';
require $views . '/icon.php';

$storefront = $useComponentStyles = $productDetail = true;
$slug = catalogSlug($_GET['slug'] ?? null);
$product = null;
$message = 'Perfume não encontrado.';

try {
    if ($slug !== '') {
        $product = (new ProdutoRepository(catalogConnection()))->encontrarAtivo($slug);
    }
    if ($product === null) {
        http_response_code(404);
    }
} catch (RuntimeException $error) {
    catalogUnavailable($error);
    $message = 'O catálogo está temporariamente indisponível.';
}

$title = ($product['nome'] ?? $message) . ' — Maison Rosée';
require $views . '/head.php';
?>
<body class="storefront" id="inicio">
    <?php require $views . '/header.php'; ?>
    <main id="conteudo" class="site-main product-detail container-fluid" tabindex="-1">
        <a href="/#mais-vendidos" class="theme-link mb-3">Voltar à vitrine</a>
        <h1><?= e($product['nome'] ?? $message) ?></h1>
        <?php if ($product !== null): ?>
            <p class="product-detail__category"><?= e($product['categoria_nome']) ?></p>
            <?php require $views . '/product-card.php'; ?>
            <noscript><p>Ative o JavaScript para ver a foto e os detalhes do perfume.</p></noscript>
        <?php endif; ?>
    </main>
    <?php require $views . '/mobile-nav.php'; ?>
    <?php require $views . '/footer.php'; ?>
    <?php require $views . '/store-dialogs.php'; ?>
</body>
</html>
