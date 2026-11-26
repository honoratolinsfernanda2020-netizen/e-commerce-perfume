<ul class="list-unstyled d-grid gap-2 mb-3" aria-label="Produtos">
    <?php foreach ($lines as $line): ?>
        <?php $image = productImageUrl($line['image']); ?>
        <li class="cart-panel cart-item">
            <?php if ($image !== ''): ?>
                <img class="cart-item__image" width="80" height="88" src="<?= e($image) ?>" alt="<?= e('Frasco de ' . $line['name']) ?>">
            <?php else: ?>
                <span class="cart-item__image cart-item__placeholder">Sem foto</span>
            <?php endif; ?>
            <div>
                <p class="cart-item__name mb-1"><strong><?= e($line['name']) ?></strong></p>
                <p class="mb-1"><?= $line['quantity'] ?> × <?= e(formatCents($line['unit'])) ?></p>
                <p class="mb-0">Subtotal <strong><?= $line['subtotal'] !== null ? e(formatCents($line['subtotal'])) : 'Indisponível' ?></strong></p>
            </div>
        </li>
    <?php endforeach; ?>
</ul>
