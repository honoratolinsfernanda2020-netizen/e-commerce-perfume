<?php

declare(strict_types=1);

if (!empty($_SERVER['PATH_INFO'])) {
    http_response_code(404);
    exit('Página não encontrada.');
}

$root = dirname(__DIR__);
$views = $root . '/src/Views';
require $root . '/src/Support/catalog.php';
require $root . '/src/Support/cart.php';
require $root . '/src/Auth/session.php';
require $views . '/icon.php';

startStoreSession();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
$cartState = null;
$status = 200;
$message = '';
$cart = $_SESSION['cart'] ?? [];

if ($method === 'POST' && !validCsrf($_POST['csrf'] ?? null)) {
    $status = 403;
    $message = 'O formulário expirou. Atualize a página e tente novamente.';
} elseif (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    $status = 405;
    $message = 'Método não permitido.';
} else {
    try {
        $service = new CartService(new ProdutoRepository(catalogConnection()), $cart);
        if ($method === 'POST') {
            try {
                $action = $_POST['acao'] ?? null;
                if ($action === 'limpar') {
                    $cartState = $service->clear();
                } else {
                    $id = cartPositiveInt($_POST['produto_id'] ?? null, 'Informe um produto válido.');
                    $cartState = match ($action) {
                        'adicionar', 'atualizar' => ($action === 'adicionar' ? $service->add(...) : $service->update(...))(
                            $id, cartPositiveInt($_POST['quantidade'] ?? null, 'Informe uma quantidade inteira positiva.')
                        ),
                        'aumentar' => $service->increase($id),
                        'diminuir' => $service->decrease($id),
                        'remover' => $service->remove($id),
                        default => throw new DomainException('Ação inválida para a sacola.'),
                    };
                }
                $_SESSION['cart'] = $cart;
                unset($_SESSION['checkout_attempt']);
                $message = match ($action) {
                    'adicionar' => 'Produto adicionado à sacola.',
                    'remover' => 'Produto removido da sacola.',
                    'limpar' => 'Sacola esvaziada.',
                    default => 'Quantidade atualizada.',
                };
            } catch (DomainException $error) {
                $status = 422;
                $message = $error->getMessage();
                $cartState = $service->summary();
            }
        } else {
            $cartState = $service->summary();
        }
    } catch (RuntimeException $error) {
        catalogUnavailable($error);
        $status = 503;
        $message = 'A sacola está temporariamente indisponível. Tente novamente.';
    }
}

$cartCount = CartService::count($cart);
if ($wantsJson) {
    $html = null;
    if ($cartState !== null) {
        ob_start();
        require $views . '/cart-content.php';
        $html = ob_get_clean();
    }
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'count' => $cartCount,
        'label' => cartCountLabel($cartCount),
        'totalCents' => $cartState['total'] ?? null,
        'message' => $message,
        'html' => $html,
        'error' => $status >= 400,
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === 'POST' && in_array($status, [200, 422], true)) {
    $_SESSION['cart_notice'] = ['message' => $message, 'error' => $status >= 400];
    header('Location: /carrinho.php', true, 303);
    exit;
}

$notice = ['message' => $message, 'error' => $status >= 400];
if ($method === 'GET' && isset($_SESSION['cart_notice'])) {
    if ($status === 200) {
        $notice = $_SESSION['cart_notice'];
    }
    unset($_SESSION['cart_notice']);
}

http_response_code($status);
$title = 'Sacola — Maison Rosée';
$storefront = $useComponentStyles = $isCartPage = true;
require $views . '/head.php';
?>
<body class="storefront" id="inicio">
    <?php require $views . '/header.php'; ?>
    <main id="conteudo" class="site-main container-fluid py-4" tabindex="-1">
        <h1 id="cart-title" tabindex="-1">Minha sacola</h1>
        <p class="cart-message" role="status" data-cart-feedback<?= $notice['error'] ? ' data-error' : '' ?>><?= e($notice['message']) ?></p>
        <div data-cart-content>
            <?php if ($cartState !== null): ?>
                <?php require $views . '/cart-content.php'; ?>
            <?php endif; ?>
        </div>
    </main>
    <?php require $views . '/mobile-nav.php'; ?>
    <?php require $views . '/footer.php'; ?>
    <?php require $views . '/store-dialogs.php'; ?>
</body>
</html>
