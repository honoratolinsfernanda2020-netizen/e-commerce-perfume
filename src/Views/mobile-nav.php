<nav class="mobile-nav" aria-label="Navegação principal" data-mobile-nav>
    <a class="mobile-nav__item" href="/#inicio"<?= empty($productDetail) && empty($isCartPage) && !isset($accountView) ? ' aria-current="location"' : '' ?>><?= icon('home') ?>Início</a>
    <a class="mobile-nav__item" href="/#categorias"><?= icon('grid') ?>Categorias</a>
    <a class="mobile-nav__item" href="/#favoritos"><?= icon('heart') ?>Favoritos</a>
    <?php $bagMobile = true; require __DIR__ . '/cart-bag-link.php'; ?>
    <button class="mobile-nav__item" type="button" data-dialog="perfil"<?= isset($accountView) ? ' aria-current="page"' : '' ?>><?= icon('profile') ?><?= empty($account) ? 'Entrar' : 'Minha conta' ?></button>
</nav>
