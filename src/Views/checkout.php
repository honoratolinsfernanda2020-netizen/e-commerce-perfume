<p>Simulação escolar. Escolher uma forma de pagamento confirma o pedido fictício.</p>
<?php if ($message !== ''): ?>
    <p class="cart-problem" role="alert"><?= e($message) ?></p>
<?php endif; ?>
<?php if ($token !== null): ?>
    <?php
    $lines = array_map(static fn (array $item): array => [
        'name' => $item['product']['nome'],
        'image' => $item['product']['imagem'],
        'quantity' => $item['quantity'],
        'unit' => $item['unit'],
        'subtotal' => $item['subtotal'],
    ], $review['items']);
    ?>
    <h2>Resumo do pedido</h2>
    <?php require __DIR__ . '/purchase-lines.php'; ?>
    <p>Total <strong data-purchase-total><?= e(formatCents($review['total'])) ?></strong></p>
    <form method="post" action="/checkout.php" class="mb-3">
        <?php require __DIR__ . '/csrf-field.php'; ?>
        <input type="hidden" name="tentativa" value="<?= e($token) ?>">
        <fieldset>
            <legend>Pagamento simulado</legend>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach (CheckoutService::METHODS as $key => $label): ?>
                    <button class="mr-action mr-action--primary" type="submit" name="metodo" value="<?= e($key) ?>">Confirmar com <?= e($label) ?></button>
                <?php endforeach; ?>
            </div>
        </fieldset>
    </form>
<?php endif; ?>
<a href="/carrinho.php">Voltar à sacola</a>
