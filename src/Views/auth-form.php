<?php
$fields = [
    'email' => ['E-mail', 'email', 'email', $email, null, AUTH_EMAIL_MAX],
    'senha' => ['Senha', 'password', $register ? 'new-password' : 'current-password', null, $register ? AUTH_PASSWORD_MIN : null, AUTH_PASSWORD_MAX],
];
if ($register) {
    $fields = ['nome' => ['Nome', 'text', 'name', $name, 2, AUTH_NAME_MAX]] + $fields;
}
?>
<?php if ($notice !== ''): ?>
    <p role="status"><?= e($notice) ?></p>
<?php endif; ?>
<?php if ($formError !== ''): ?>
    <p role="alert"><?= e($formError) ?></p>
<?php endif; ?>
<form method="post" action="<?= e($formPath) ?>" class="d-grid gap-3">
    <?php require __DIR__ . '/csrf-field.php'; ?>
    <?php if ($destination !== ''): ?>
        <input type="hidden" name="destino" value="<?= e($destination) ?>">
    <?php endif; ?>
    <?php foreach ($fields as $field => [$label, $type, $autocomplete, $value, $minimum, $maximum]): ?>
        <?php
        $invalid = isset($errors[$field]);
        $newPassword = $register && $field === 'senha';
        $message = $errors[$field] ?? ($newPassword ? AUTH_PASSWORD_HINT : '');
        ?>
        <div class="d-grid gap-1">
            <label for="auth-<?= e($field) ?>"><?= e($label) ?></label>
            <input class="store-input" id="auth-<?= e($field) ?>" name="<?= e($field) ?>"
                type="<?= e($type) ?>" autocomplete="<?= e($autocomplete) ?>" required maxlength="<?= $maximum ?>"
                <?php if ($value !== null): ?>value="<?= e($value) ?>"<?php endif; ?>
                <?php if ($minimum !== null): ?>minlength="<?= $minimum ?>"<?php endif; ?>
                <?php if ($invalid): ?>aria-invalid="true"<?php endif; ?>
                <?php if ($message !== ''): ?>aria-describedby="auth-<?= e($field) ?>-hint"<?php endif; ?>
                <?php if ($newPassword): ?>data-registration-password<?php endif; ?>>
            <?php if ($message !== ''): ?>
                <small id="auth-<?= e($field) ?>-hint"><?= e($message) ?></small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <button type="submit" class="mr-action mr-action--primary"><?= e($heading) ?></button>
</form>
<p class="mt-3 mb-0">
    <?php if ($register): ?>
        Já tem conta? <a href="/login.php<?= $destination === 'checkout' ? '?destino=checkout' : '' ?>">Entrar</a>
    <?php else: ?>
        Primeira visita? <a href="/cadastro.php<?= $destination === 'checkout' ? '?destino=checkout' : '' ?>">Cadastrar</a>
    <?php endif; ?>
</p>
