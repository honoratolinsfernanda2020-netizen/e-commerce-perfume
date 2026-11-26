<?php
$indicators = [
    'Total de produtos' => (string) $inventory['total'],
    'Produtos ativos' => (string) $inventory['ativos'],
    'Estoque baixo' => (string) $inventory['baixos'],
    'Pedidos realizados' => (string) $sales['pedidos'],
    'Vendas simuladas' => formatDecimal($sales['vendas']),
];
?>
<div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-2 g-md-3 mb-4">
    <?php foreach ($indicators as $label => $value): ?>
        <div class="col">
            <dl class="cart-panel admin-metric h-100 mb-0">
                <dt><?= e($label) ?></dt>
                <dd><?= e($value) ?></dd>
            </dl>
        </div>
    <?php endforeach; ?>
</div>
<p>O indicador de estoque baixo conta perfumes ativos com até <?= AdminCatalog::LOW_STOCK ?> unidades. Vendas simuladas incluem pedidos confirmados.</p>
<a class="theme-link" href="/admin/produto-form.php">Cadastrar perfume</a>
