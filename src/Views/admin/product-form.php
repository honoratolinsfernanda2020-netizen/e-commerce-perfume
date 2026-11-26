<form class="cart-panel admin-form" method="post" action="<?= e($path) ?>">
    <?php require dirname(__DIR__) . '/csrf-field.php'; ?>
    <input type="hidden" name="estoque_anterior" value="<?= e($fields['estoque_anterior']) ?>">
    <div>
        <label for="nome">Nome</label>
        <input class="store-input" id="nome" name="nome" maxlength="150" value="<?= e($fields['nome']) ?>" required>
    </div>
    <div>
        <label for="categoria_id">Categoria</label>
        <select class="store-input" id="categoria_id" name="categoria_id" required>
            <option value="">Selecione uma categoria ativa</option>
            <?php foreach ($categories as $option): ?>
                <option value="<?= (int) $option['id'] ?>"<?= $fields['categoria_id'] === (string) $option['id'] ? ' selected' : '' ?>><?= e($option['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="admin-form__wide">
        <label for="descricao">Descrição</label>
        <textarea class="store-input" id="descricao" name="descricao" rows="4" maxlength="10000" required><?= e($fields['descricao']) ?></textarea>
    </div>
    <div>
        <label for="preco">Preço em reais</label>
        <input class="store-input" id="preco" name="preco" inputmode="decimal" maxlength="11" value="<?= e($fields['preco']) ?>" required>
    </div>
    <div>
        <label for="estoque">Estoque em unidades</label>
        <input class="store-input" type="number" min="0" max="<?= AdminCatalog::MAX_STOCK ?>" step="1" id="estoque" name="estoque" value="<?= e($fields['estoque']) ?>" required>
        <?php if ($id !== null): ?><small>Estoque atual <?= (int) $product['estoque'] ?>.</small><?php endif; ?>
    </div>
    <?php foreach (['imagem' => 'Imagem', 'imagem_alternativa' => 'Imagem alternativa (opcional)'] as $key => $label): ?>
        <div>
            <label for="<?= e($key) ?>"><?= e($label) ?></label>
            <select class="store-input" id="<?= e($key) ?>" name="<?= e($key) ?>"<?= $key === 'imagem' ? ' required' : '' ?>>
                <option value=""><?= $key === 'imagem' ? 'Selecione uma imagem' : 'Usar a imagem principal' ?></option>
                <?php foreach ($images as $file => $filename): ?>
                    <option value="<?= e($file) ?>"<?= $fields[$key] === $file ? ' selected' : '' ?>><?= e($filename) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endforeach; ?>
    <div class="admin-form__wide d-flex flex-wrap gap-2">
        <button class="mr-action mr-action--primary" type="submit">Salvar perfume</button>
        <a class="mr-action mr-action--outline text-decoration-none" href="/admin/produtos.php">Cancelar</a>
    </div>
</form>
