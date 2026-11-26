<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
require $root . '/src/Support/admin.php';
$pdo = adminRequest(write: true);
$path = '/admin/produtos.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = adminId($_POST['id'] ?? null, 'Produto não encontrado.');
    $action = $_POST['acao'] ?? null;
    if (!in_array($action, ['ativar', 'desativar'], true)) {
        authStop(422, 'Ação inválida.');
    }
    $active = $action === 'ativar';
    adminWrite(
        fn () => (new AdminCatalog($pdo))->setProductActive($id, $active),
        $path, $active ? 'Produto ativado.' : 'Produto desativado.', $path,
    );
}

$search = catalogSearch($_GET['q'] ?? null);
$categoryFilter = catalogSlug($_GET['categoria'] ?? null);
try {
    $categories = (new CategoriaRepository($pdo))->listar(incluirInativas: true);
    $products = (new ProdutoRepository($pdo))->listarAdmin($categoryFilter, $search);
} catch (RuntimeException $error) {
    adminUnavailable($error);
}

$notice = adminNotice($path);
$heading = 'Produtos';
$adminSection = 'produtos';
$adminView = 'products.php';
require $root . '/src/Views/admin/layout.php';
