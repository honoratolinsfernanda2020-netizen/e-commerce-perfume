<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
require $root . '/src/Support/admin.php';
$pdo = adminRequest(write: true);
$path = '/admin/categorias.php';
$id = isset($_GET['id']) ? adminId($_GET['id'], 'Categoria não encontrada.') : null;
$formPath = $path . ($id === null ? '' : '?id=' . $id);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['acao'] ?? null;
    $service = new AdminCatalog($pdo);
    if ($action === 'salvar') {
        $fields = adminFields(['nome']);
        adminWrite(fn () => $service->saveCategory($id, $fields['nome']), $path, 'Categoria salva.', $formPath, $fields);
    }
    if (!in_array($action, ['ativar', 'desativar'], true)) {
        authStop(422, 'Ação inválida.');
    }
    $target = adminId($_POST['id'] ?? null, 'Categoria não encontrada.');
    $active = $action === 'ativar';
    adminWrite(fn () => $service->setCategoryActive($target, $active), $path, $active ? 'Categoria ativada.' : 'Categoria desativada.', $path);
}

try {
    $repository = new CategoriaRepository($pdo);
    $categories = $repository->listar(incluirInativas: true);
    $category = $id === null ? [] : $repository->encontrar($id);
} catch (RuntimeException $error) {
    adminUnavailable($error);
}
if ($category === null) {
    authStop(404, 'Categoria não encontrada.');
}
$notice = adminNotice($formPath);
$name = $notice['values']['nome'] ?? $category['nome'] ?? '';
$heading = 'Categorias';
$adminSection = 'categorias';
$adminView = 'categories.php';
require $root . '/src/Views/admin/layout.php';
