<a href="/carrinho.php" class="<?= $bagMobile ? 'mobile-nav__item mobile-nav__bag' : 'header-bag mr-action mr-action--icon' ?>"
    aria-label="<?= e(cartCountLabel($cartCount)) ?>" data-cart-link<?= !empty($isCartPage) ? ' aria-current="page"' : '' ?>>
    <?= icon('bag') ?>
    <?php if ($bagMobile): ?><span>Sacola</span><?php endif; ?>
    <mr-badge label="<?= $cartCount ?>" variant="count" aria-hidden="true"></mr-badge>
</a>
