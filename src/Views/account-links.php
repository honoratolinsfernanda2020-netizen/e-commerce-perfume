<div class="d-flex flex-wrap gap-2 align-items-center mb-3">
    <?php if (empty($account)): ?>
        <a class="theme-link" href="/login.php">Entrar</a>
        <a class="mr-action mr-action--outline text-decoration-none" href="/cadastro.php">Cadastrar</a>
    <?php else: ?>
        <a class="theme-link" href="/conta.php">Minha conta</a>
        <?php require __DIR__ . '/logout-form.php'; ?>
    <?php endif; ?>
</div>
