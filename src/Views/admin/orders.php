<?php if ($orders === []): ?>
    <p class="cart-panel">Nenhum pedido realizado.</p>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($orders as $order): ?>
            <article class="cart-panel admin-order" aria-labelledby="order-<?= $order['id'] ?>">
                <h2 class="cart-item__name" id="order-<?= $order['id'] ?>">Pedido #<?= $order['id'] ?></h2>
                <dl class="admin-meta mb-3">
                    <div><dt>Cliente</dt><dd><?= e($order['customer']) ?></dd></div>
                    <div><dt>Data</dt><dd><time datetime="<?= e(str_replace(' ', 'T', $order['date'])) ?>"><?= e((new DateTimeImmutable($order['date']))->format('d/m/Y H:i')) ?></time></dd></div>
                    <div><dt>Pagamento</dt><dd><?= e(CheckoutService::METHODS[$order['method']]) ?> simulado</dd></div>
                    <div><dt>Status</dt><dd><?= e(orderStatusLabel($order['status'])) ?></dd></div>
                    <div><dt>Total</dt><dd><strong><?= e(formatCents($order['total'])) ?></strong></dd></div>
                </dl>
                <?php if ($adminDetail): ?>
                    <?php if ($order['lines'] === []): ?>
                        <p>Este pedido não tem itens registrados.</p>
                    <?php else: ?>
                        <?php $lines = $order['lines']; require dirname(__DIR__) . '/purchase-lines.php'; ?>
                    <?php endif; ?>
                    <a href="/admin/pedidos.php">Voltar a pedidos</a>
                <?php else: ?>
                    <a class="mr-action mr-action--outline text-decoration-none" href="/admin/pedido.php?id=<?= $order['id'] ?>">Ver pedido #<?= $order['id'] ?></a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
