<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<header class="site-header">
    <div class="site-header__inner container-fluid">
        <mr-icon-button icon="menu" aria-label="Abrir menu" data-dialog="menu"<?= ($storefront ?? false) ? '' : ' disabled' ?>></mr-icon-button>
        <a class="brand" href="/" aria-label="Maison Rosée, início">
            <span class="brand__ornament" aria-hidden="true"><img src="/assets/img/flor.svg" width="24" height="24" alt=""></span>
            <span class="brand__name">Maison Rosée</span>
            <span class="brand__tagline">Perfumes de luxo</span>
        </a>
        <div class="d-flex justify-content-end">
            <?php if ($storefront ?? false): ?>
                <mr-icon-button class="d-none d-md-inline-block" icon="profile" aria-label="<?= empty($account) ? 'Entrar ou cadastrar' : 'Minha conta' ?>" data-dialog="perfil"></mr-icon-button>
            <?php endif; ?>
            <mr-icon-button icon="search" aria-label="Buscar perfumes" data-dialog="busca"<?= ($storefront ?? false) ? '' : ' disabled' ?>></mr-icon-button>
            <?php if ($storefront ?? false): ?>
                <?php $bagMobile = false; require __DIR__ . '/cart-bag-link.php'; ?>
            <?php else: ?>
                <div class="header-bag">
                    <mr-icon-button icon="bag" aria-label="Sacola, 0 itens" disabled></mr-icon-button>
                    <mr-badge label="0" variant="count" aria-hidden="true"></mr-badge>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php if (($storefront ?? false) && empty($isCartPage)): ?>
    <p class="cart-message cart-message--floating" role="status" data-cart-feedback></p>
<?php endif; ?>
