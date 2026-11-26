<?php
$stock = (int) $product['estoque'];
$detail = $productDetail ?? false;
$wideImage = productImageUrl($product['imagem_alternativa']);
?>
<mr-product-card
    product-id="<?= e($product['slug']) ?>"
    name="<?= e($product['nome']) ?>"
    description="<?= e($product['descricao']) ?>"
    price-cents="<?= priceInCents($product['preco']) ?>"
    image-src="<?= e(productImageUrl($product['imagem'])) ?>"
    <?php if ($wideImage !== ''): ?>wide-image-src="<?= e($wideImage) ?>"<?php endif; ?>
    <?php if ($detail): ?>
        stock-label="<?= $stock === 0 ? 'Sem estoque' : ($stock === 1 ? '1 unidade em estoque' : "$stock unidades em estoque") ?>"
    <?php else: ?>
        detail-href="/produto.php?slug=<?= rawurlencode($product['slug']) ?>"
    <?php endif; ?>
    <?= $stock === 0 ? 'unavailable' : '' ?>
>
    <form method="post" action="/carrinho.php" data-cart-add data-cart-form>
        <?php require __DIR__ . '/csrf-field.php'; ?>
        <input type="hidden" name="acao" value="adicionar">
        <input type="hidden" name="produto_id" value="<?= (int) $product['id'] ?>">
        <input type="hidden" name="quantidade" value="1">
        <button type="submit" class="mr-action mr-action--primary"<?= $stock === 0 ? ' disabled' : '' ?>>
            <?= e($stock === 0 ? $product['nome'] . ' (sem estoque)' : 'Comprar ' . $product['nome']) ?>
        </button>
    </form>
</mr-product-card>
