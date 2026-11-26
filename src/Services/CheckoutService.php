<?php

declare(strict_types=1);

final class CheckoutService
{
    public const METHODS = ['pix' => 'PIX', 'boleto' => 'Boleto', 'cartao' => 'Cartão de crédito'];

    private readonly ProdutoRepository $products;
    private readonly PedidoRepository $orders;

    public function __construct(private readonly PDO $pdo)
    {
        $this->products = new ProdutoRepository($pdo);
        $this->orders = new PedidoRepository($pdo);
    }

    public function review(array $cart): array
    {
        return CartService::summarize($cart, $this->products->listarPorIds(array_keys($cart)));
    }

    public static function validateReview(array $review): void
    {
        if ($review['items'] === []) {
            throw new DomainException('Adicione um perfume à sacola para finalizar a compra.');
        }
        foreach ($review['items'] as $item) {
            if ($item['problem'] !== '') {
                throw new DomainException(($item['product']['nome'] ?? 'Perfume') . ': ' . $item['problem']);
            }
        }
        if ($review['total'] === null || $review['total'] > 9_999_999_999) {
            throw new DomainException('O total excede o limite do pedido. Reduza as quantidades na sacola.');
        }
    }

    public static function quote(array $review): string
    {
        $prices = [];
        foreach ($review['items'] as $id => $item) {
            $prices[$id] = [$item['quantity'], $item['unit']];
        }
        ksort($prices);

        return hash('sha256', json_encode($prices, JSON_THROW_ON_ERROR));
    }

    public function confirmedAttempt(int $userId, string $token): ?int
    {
        return $this->orders->porTentativa($userId, $token);
    }

    public function confirm(int $userId, string $token, string $method, array $cart, string $quote): int
    {
        if (!isset(self::METHODS[$method])) {
            throw new DomainException('Selecione uma forma de pagamento simulada.');
        }

        $this->pdo->beginTransaction();
        try {
            $products = $this->products->listarPorIds(array_keys($cart), bloquear: true);
            $existing = $this->confirmedAttempt($userId, $token);
            if ($existing !== null) {
                $this->pdo->commit();

                return $existing;
            }

            $review = CartService::summarize($cart, $products);
            self::validateReview($review);
            if (!hash_equals($quote, self::quote($review))) {
                throw new DomainException('Os preços mudaram. Revise o novo resumo antes de confirmar.');
            }

            $id = $this->orders->criar($userId, $method, centsToDecimal($review['total']), $token);
            $this->orders->registrarItens($id, $review['items']);
            foreach ($cart as $productId => $quantity) {
                if (!$this->products->baixarEstoque($productId, $quantity)) {
                    throw new DomainException('O estoque mudou. Revise sua sacola.');
                }
            }
            $this->pdo->commit();

            return $id;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) {
                $existing = $this->confirmedAttempt($userId, $token);
                if ($existing !== null) {
                    return $existing;
                }
            }
            throw $error;
        }
    }
}
