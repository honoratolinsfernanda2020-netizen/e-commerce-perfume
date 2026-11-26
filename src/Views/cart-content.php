<?php if ($cartState['items'] === []): ?>
    <section class="cart-panel" aria-labelledby="cart-empty">
        <h2 id="cart-empty">Sua sacola está vazia</h2>
        <a class="theme-link" href="/#mais-vendidos">Explorar perfumes</a>
    </section>
<?php else: ?>
    <div class="cart-layout">
        <ul class="list-unstyled d-grid gap-3 mb-0" aria-label="Itens da sacola">
            <?php foreach ($cartState['items'] as $id => $item): ?>
                <?php
                $product = $item['product'];
                $name = $product['nome'] ?? 'Produto indisponível';
                $image = productImageUrl($product['imagem'] ?? null);
                ?>
                <li class="cart-panel cart-item" data-cart-item="<?= $id ?>">
                    <?php if ($image !== ''): ?>
                        <img class="cart-item__image" width="80" height="88" src="<?= e($image) ?>" alt="<?= e('Frasco de ' . $name) ?>" loading="lazy">
                    <?php else: ?>
                        <span class="cart-item__image cart-item__placeholder">Sem foto</span>
                    <?php endif; ?>
                    <div>
                        <h2 class="cart-item__name">
                            <?php if (!empty($product['ativo'])): ?>
                                <a href="/produto.php?slug=<?= rawurlencode($product['slug']) ?>"><?= e($name) ?></a>
                            <?php else: ?>
                                <?= e($name) ?>
                            <?php endif; ?>
                        </h2>
                        <p class="mb-1">Preço unitário <strong><?= $item['unit'] === null ? '—' : e(formatCents($item['unit'])) ?></strong></p>
                        <p class="mb-0">Subtotal <strong><?= $item['subtotal'] === null ? '—' : e(formatCents($item['subtotal'])) ?></strong></p>
                        <?php if ($item['problem'] !== ''): ?>
                            <p class="cart-problem mt-2 mb-0"><?= e($item['problem']) ?></p>
                        <?php endif; ?>
                    </div>
                    <form method="post" action="/carrinho.php" data-cart-form class="cart-item__actions">
                        <?php require __DIR__ . '/csrf-field.php'; ?>
                        <input type="hidden" name="produto_id" value="<?= $id ?>">
                        <div class="cart-quantity" role="group" aria-label="<?= e('Quantidade de ' . $name) ?>">
                            <button class="mr-action mr-action--outline" type="submit" name="acao" value="diminuir"
                                id="cart-minus-<?= $id ?>" aria-label="<?= e('Diminuir quantidade de ' . $name) ?>"<?= $item['canDecrease'] ? '' : ' disabled' ?>>−</button>
                            <span data-cart-quantity><?= $item['quantity'] ?></span>
                            <button class="mr-action mr-action--outline" type="submit" name="acao" value="aumentar"
                                id="cart-plus-<?= $id ?>" aria-label="<?= e('Aumentar quantidade de ' . $name) ?>"<?= $item['canIncrease'] ? '' : ' disabled' ?>>+</button>
                        </div>
                        <button class="mr-action mr-action--outline" type="submit" name="acao" value="remover"
                            id="cart-remove-<?= $id ?>" aria-label="<?= e('Remover ' . $name) ?>">Remover</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
        <section class="cart-panel cart-summary" aria-labelledby="cart-summary-title">
            <h2 id="cart-summary-title">Resumo</h2>
            <p class="d-flex flex-wrap justify-content-between gap-2">
                <span>Total geral</span>
                <strong data-cart-total><?= $cartState['total'] === null ? 'Indisponível' : e(formatCents($cartState['total'])) ?></strong>
            </p>
            <?php if (array_filter(array_column($cartState['items'], 'problem')) !== []): ?>
                <p class="cart-problem">O total considera apenas os itens com estoque suficiente.</p>
            <?php endif; ?>
            <?php if ($cartState['total'] === null): ?>
                <p class="cart-problem">O total excede o limite de cálculo. Reduza as quantidades ou remova itens.</p>
            <?php endif; ?>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($cartState['total'] !== null && array_filter(array_column($cartState['items'], 'problem')) === []): ?>
                    <a class="theme-link" href="/checkout.php">Finalizar compra</a>
                <?php endif; ?>
                <a class="theme-link" href="/#mais-vendidos">Continuar comprando</a>
                <form method="post" action="/carrinho.php" data-cart-form>
                    <?php require __DIR__ . '/csrf-field.php'; ?>
                    <button class="mr-action mr-action--outline" type="submit" name="acao" value="limpar" id="cart-clear">Esvaziar</button>
                </form>
            </div>
        </section>
    </div>
<?php endif; ?>
