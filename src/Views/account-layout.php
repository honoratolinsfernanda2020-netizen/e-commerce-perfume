<?php
$storefront = $useComponentStyles = true;
$title = $heading . ' — Maison Rosée';
require_once __DIR__ . '/icon.php';
require __DIR__ . '/head.php';
?>
<body class="storefront" id="inicio">
    <?php require __DIR__ . '/header.php'; ?>
    <main id="conteudo" class="site-main container-fluid py-4" tabindex="-1">
        <section class="account-panel<?= !empty($purchasePage) ? ' purchase-panel' : '' ?>" aria-labelledby="account-title">
            <h1 id="account-title"><?= e($heading) ?></h1>
            <?php require __DIR__ . '/' . $accountView; ?>
        </section>
    </main>
    <?php require __DIR__ . '/mobile-nav.php'; ?>
    <?php require __DIR__ . '/footer.php'; ?>
    <?php require __DIR__ . '/store-dialogs.php'; ?>
</body>
</html>
