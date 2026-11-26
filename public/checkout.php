<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/Support/checkout.php';

$user = requireAuthenticatedUser(checkout: true);
$cart = $_SESSION['cart'] ?? [];
$attempt = $_SESSION['checkout_attempt'] ?? null;
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    authStop(405, 'Método não permitido.');
}
if ($method === 'POST' && !validCsrf($_POST['csrf'] ?? null)) {
    authStop(403, AUTH_CSRF_ERROR);
}

$review = null;
$token = null;
$message = '';

try {
    $checkout = new CheckoutService(databaseConnection());
    if ($method === 'POST') {
        $submitted = $_POST['tentativa'] ?? null;
        $payment = $_POST['metodo'] ?? null;
        try {
            if (!is_string($submitted) || !preg_match('/\A[a-f0-9]{64}\z/', $submitted)) {
                throw new DomainException('A tentativa expirou. Revise o resumo para continuar.');
            }
            $matches = $attempt !== null && hash_equals($attempt['token'], $submitted) && $attempt['cart'] === $cart;
            $id = $checkout->confirmedAttempt((int) $user['id'], $submitted);
            if ($id === null) {
                if (!$matches) {
                    throw new DomainException('A sacola mudou. Revise o resumo para continuar.');
                }
                $id = $checkout->confirm((int) $user['id'], $submitted, is_string($payment) ? $payment : '', $cart, $attempt['quote']);
            }
            if ($matches) {
                unset($_SESSION['cart'], $_SESSION['cart_notice'], $_SESSION['checkout_attempt']);
            }
            authRedirect('/confirmacao.php?id=' . $id);
        } catch (DomainException $error) {
            http_response_code(422);
            $message = $error->getMessage();
        } catch (PDOException $error) {
            $message = purchaseUnavailable($error);
        }
    }

    $review = $checkout->review($cart);
    try {
        CheckoutService::validateReview($review);
        $quote = CheckoutService::quote($review);
        if ($attempt === null || $attempt['cart'] !== $cart || $attempt['quote'] !== $quote) {
            $attempt = ['token' => bin2hex(random_bytes(32)), 'cart' => $cart, 'quote' => $quote];
            $_SESSION['checkout_attempt'] = $attempt;
        }
        $token = $attempt['token'];
    } catch (DomainException $error) {
        if ($message === '') {
            $message = $error->getMessage();
        }
    }
} catch (RuntimeException $error) {
    $message = purchaseUnavailable($error);
}

$heading = 'Finalizar compra';
$purchasePage = true;
$accountView = 'checkout.php';
require dirname(__DIR__) . '/src/Views/account-layout.php';
