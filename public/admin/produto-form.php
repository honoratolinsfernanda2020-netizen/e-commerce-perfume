<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
require $root . '/src/Support/admin.php';
$pdo = adminRequest(write: true);
$id = isset($_GET['id']) ? adminId($_GET['id'], 'Produto não encontrado.') : null;
$path = '/admin/produto-form.php' . ($id === null ? '' : '?id=' . $id);
$keys = ['nome', 'descricao', 'categoria_id', 'preco', 'estoque', 'imagem', 'imagem_alternativa', 'estoque_anterior'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = adminFields($keys);
    adminWrite(
        fn () => (new AdminCatalog($pdo))->saveProduct($id, $fields),
        '/admin/produtos.php', $id === null ? 'Produto cadastrado.' : 'Produto atualizado.', $path, $fields,
    );
}

try {
    $categories = (new CategoriaRepository($pdo))->listar();
    $product = $id === null ? [] : ((new ProdutoRepository($pdo))->listarPorIds([$id])[$id] ?? null);
} catch (RuntimeException $error) {
    adminUnavailable($error);
}
if ($product === null) {
    authStop(404, 'Produto não encontrado.');
}
$fields = [];
foreach ($keys as $key) {
    $fields[$key] = (string) ($product[$key] ?? '');
}
$notice = adminNotice($path);
$fields = array_replace($fields, $notice['values'] ?? []);
$fields['estoque_anterior'] = (string) ($product['estoque'] ?? '');
$images = AdminCatalog::images();
$heading = $id === null ? 'Cadastrar perfume' : 'Editar perfume';
$adminSection = 'produtos';
$adminView = 'product-form.php';
require $root . '/src/Views/admin/layout.php';
