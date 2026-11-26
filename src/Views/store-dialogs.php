<?php
$dialogs = [
    'menu' => 'Menu',
    'busca' => 'Buscar perfumes',
    'perfil' => empty($account) ? 'Acesse sua conta' : 'Minha conta',
];
?>
<?php foreach ($dialogs as $dialog => $label): ?>
    <dialog id="<?= $dialog ?>" class="store-dialog" aria-labelledby="<?= $dialog ?>-titulo">
        <h2 id="<?= $dialog ?>-titulo"><?= $label ?></h2>
        <?php if ($dialog === 'menu'): ?>
            <nav aria-label="Menu da loja" class="d-grid gap-2 mb-3">
                <a href="/#inicio">Início</a>
                <a href="/#categorias">Categorias</a>
                <a href="/#mais-vendidos">Mais vendidos</a>
                <a href="/#favoritos">Favoritos</a>
                <a href="/carrinho.php">Sacola</a>
            </nav>
            <?php require __DIR__ . '/account-links.php'; ?>
        <?php elseif ($dialog === 'busca'): ?>
            <form class="d-grid gap-2 mb-3" method="get" action="/#mais-vendidos" data-search>
                <label for="termo">Nome do perfume</label>
                <input class="store-input" id="termo" type="search" name="q" value="<?= e($searchTerm ?? '') ?>" maxlength="100" autofocus>
                <?php if (!empty($categorySlug)): ?>
                    <input type="hidden" name="categoria" value="<?= e($categorySlug) ?>">
                <?php endif; ?>
                <mr-button label="Buscar" data-submit-search></mr-button>
            </form>
        <?php else: ?>
            <?php require __DIR__ . '/account-links.php'; ?>
        <?php endif; ?>
        <mr-button label="Fechar" variant="outline" data-close-dialog></mr-button>
    </dialog>
<?php endforeach; ?>
