<?php if ($message !== ''): ?>
    <p class="cart-problem" role="alert"><?= e($message) ?></p>
<?php elseif ($orders === []): ?>
    <p>Você ainda não tem pedidos.</p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <article class="mb-4" aria-labelledby="order-<?= $order['id'] ?>">
            <h2 id="order-<?= $order['id'] ?>">Pedido #<?= $order['id'] ?></h2>
            <p class="mb-1">
                <time datetime="<?= e(str_replace(' ', 'T', $order['date'])) ?>"><?= e((new DateTimeImmutable($order['date']))->format('d/m/Y H:i')) ?></time>
                · <?= e(CheckoutService::METHODS[$order['method']]) ?> simulado
            </p>
            <p><?= e(orderStatusLabel($order['status'])) ?></p>
            <?php if ($order['lines'] !== []): ?>
                <?php $lines = $order['lines']; require __DIR__ . '/purchase-lines.php'; ?>
            <?php endif; ?>
            <p>Total <strong><?= e(formatCents($order['total'])) ?></strong></p>
            <?php if (!$singleOrder): ?>
                <a href="/confirmacao.php?id=<?= $order['id'] ?>">Ver pedido #<?= $order['id'] ?></a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
<a class="theme-link" href="<?= $singleOrder ? '/pedidos.php' : '/#mais-vendidos' ?>"><?= $singleOrder ? 'Meus pedidos' : 'Explorar perfumes' ?></a>
