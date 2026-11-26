<?php
$storefront = $useComponentStyles = true;
$title = $heading . ' · Administração — Maison Rosée';
$views = dirname(__DIR__);
$links = [
    'inicio' => ['/admin/', 'Visão geral'],
    'produtos' => ['/admin/produtos.php', 'Produtos'],
    'categorias' => ['/admin/categorias.php', 'Categorias'],
    'pedidos' => ['/admin/pedidos.php', 'Pedidos'],
];
require_once $views . '/icon.php';
require $views . '/head.php';
?>
<body class="storefront admin-page" id="inicio">
    <?php require $views . '/header.php'; ?>
    <main id="conteudo" class="site-main container-fluid py-4" tabindex="-1">
        <div class="admin-heading d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span>Administração</span>
            <a href="/#mais-vendidos">Ver loja</a>
        </div>
        <nav class="admin-nav d-flex flex-wrap gap-2 mb-4" aria-label="Administração">
            <?php foreach ($links as $section => [$url, $label]): ?>
                <a class="mr-action mr-action--outline text-decoration-none" href="<?= e($url) ?>"<?= $section === $adminSection ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <h1 class="mb-3"><?= e($heading) ?></h1>
        <?php if (!empty($notice)): ?>
            <p class="cart-panel<?= $notice['error'] ? ' cart-problem' : '' ?>" role="<?= $notice['error'] ? 'alert' : 'status' ?>"><?= e($notice['message']) ?></p>
        <?php endif; ?>
        <?php require __DIR__ . '/' . $adminView; ?>
    </main>
    <?php require $views . '/footer.php'; ?>
    <?php require $views . '/store-dialogs.php'; ?>
</body>
</html>
