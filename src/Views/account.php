<dl>
    <dt>Nome</dt>
    <dd><?= e($user['nome']) ?></dd>
    <dt>E-mail</dt>
    <dd><?= e($user['email']) ?></dd>
    <dt class="visually-hidden">Perfil</dt>
    <dd>
        <mr-badge label="<?= $user['perfil'] === 'admin' ? 'Administrador' : 'Cliente' ?>"></mr-badge>
    </dd>
</dl>
<div class="d-flex flex-wrap align-items-center gap-2">
    <a class="theme-link" href="/pedidos.php">Meus pedidos</a>
    <?php if ($user['perfil'] === 'admin'): ?>
        <a class="theme-link" href="/admin/">Área administrativa</a>
    <?php endif; ?>
    <?php require __DIR__ . '/logout-form.php'; ?>
</div>
