<form class="cart-panel admin-form mb-4" method="get" action="/admin/produtos.php">
    <div>
        <label for="admin-q">Nome do perfume</label>
        <input class="store-input" type="search" id="admin-q" name="q" maxlength="100" value="<?= e($search) ?>">
    </div>
    <div>
        <label for="admin-category">Categoria</label>
        <select class="store-input" id="admin-category" name="categoria">
            <option value="">Todas</option>
            <?php foreach ($categories as $option): ?>
                <option value="<?= e($option['slug']) ?>"<?= $categoryFilter === $option['slug'] ? ' selected' : '' ?>><?= e($option['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button class="mr-action mr-action--outline" type="submit">Filtrar</button>
        <a class="theme-link" href="/admin/produto-form.php">Cadastrar perfume</a>
    </div>
</form>
<?php if ($products === []): ?>
    <p class="cart-panel">Nenhum produto encontrado.</p>
<?php else: ?>
    <ul class="list-unstyled d-grid gap-2">
        <?php foreach ($products as $product): ?>
            <li class="cart-panel admin-record">
                <?php $image = productImageUrl($product['imagem']); ?>
                <?php if ($image !== ''): ?>
                    <img class="admin-thumb" src="<?= e($image) ?>" alt="" width="56" height="64" loading="lazy">
                <?php endif; ?>
                <div class="admin-record__info">
                    <h2 class="cart-item__name mb-1"><?= e($product['nome']) ?></h2>
                    <p class="mb-1"><?= e($product['categoria_nome']) ?> · <?= e(formatCents(priceInCents($product['preco']))) ?> · <?= (int) $product['estoque'] ?> em estoque</p>
                    <?php if (!$product['ativo']): ?>
                        <mr-badge label="Inativo"></mr-badge>
                    <?php elseif ((int) $product['estoque'] <= AdminCatalog::LOW_STOCK): ?>
                        <mr-badge label="<?= (int) $product['estoque'] === 0 ? 'Sem estoque' : 'Estoque baixo' ?>"></mr-badge>
                    <?php else: ?>
                        <mr-badge label="Ativo"></mr-badge>
                    <?php endif; ?>
                </div>
                <div class="admin-actions d-flex flex-wrap gap-2">
                    <a class="mr-action mr-action--outline text-decoration-none" href="/admin/produto-form.php?id=<?= (int) $product['id'] ?>">Editar</a>
                    <?php
                    $togglePath = '/admin/produtos.php';
                    $toggleId = $product['id'];
                    $toggleActive = $product['ativo'];
                    require __DIR__ . '/toggle.php';
                    ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
