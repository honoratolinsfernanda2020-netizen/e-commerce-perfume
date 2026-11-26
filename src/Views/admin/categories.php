<section class="cart-panel mb-4" aria-labelledby="category-form-title">
    <h2 id="category-form-title"><?= $id === null ? 'Cadastrar categoria' : 'Editar categoria' ?></h2>
    <form class="admin-form" method="post" action="<?= e($formPath) ?>">
        <?php require dirname(__DIR__) . '/csrf-field.php'; ?>
        <div>
            <label for="category-name">Nome</label>
            <input class="store-input" id="category-name" name="nome" maxlength="100" value="<?= e($name) ?>" required>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="mr-action mr-action--primary" type="submit" name="acao" value="salvar">Salvar categoria</button>
            <?php if ($id !== null): ?><a class="mr-action mr-action--outline text-decoration-none" href="<?= e($path) ?>">Cancelar</a><?php endif; ?>
        </div>
    </form>
</section>
<?php if ($categories === []): ?>
    <p class="cart-panel">Nenhuma categoria cadastrada.</p>
<?php else: ?>
    <ul class="list-unstyled d-grid gap-2">
        <?php foreach ($categories as $row): ?>
            <li class="cart-panel admin-record">
                <div class="admin-record__info">
                    <h2 class="cart-item__name mb-1"><?= e($row['nome']) ?></h2>
                    <mr-badge label="<?= $row['ativo'] ? 'Ativa' : 'Inativa' ?>"></mr-badge>
                </div>
                <div class="admin-actions d-flex flex-wrap gap-2">
                    <a class="mr-action mr-action--outline text-decoration-none" href="<?= e($path) ?>?id=<?= (int) $row['id'] ?>">Editar</a>
                    <?php
                    $togglePath = $path;
                    $toggleId = $row['id'];
                    $toggleActive = $row['ativo'];
                    require __DIR__ . '/toggle.php';
                    ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
