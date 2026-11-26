<div class="row g-2 g-sm-3">
    <?php foreach (['display-slot', 'display-slot display-slot--deep'] as $slotClass): ?>
        <div class="col-6">
            <div class="<?= $slotClass ?>"><?php require __DIR__ . '/perfume-placeholder.php'; ?></div>
        </div>
    <?php endforeach; ?>
</div>
