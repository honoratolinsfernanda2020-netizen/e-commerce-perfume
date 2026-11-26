<form method="post" action="<?= e($togglePath) ?>">
    <?php require dirname(__DIR__) . '/csrf-field.php'; ?>
    <input type="hidden" name="id" value="<?= (int) $toggleId ?>">
    <button class="mr-action mr-action--outline" type="submit" name="acao" value="<?= $toggleActive ? 'desativar' : 'ativar' ?>">
        <?= $toggleActive ? 'Desativar' : 'Ativar' ?>
    </button>
</form>
