<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Support/money.php';

final class CartService
{
    private array $quantities;

    public function __construct(private readonly ProdutoRepository $products, array &$quantities)
    {
        $this->quantities =& $quantities;
    }

    public static function count(array $quantities): int
    {
        return array_sum($quantities);
    }

    public function summary(): array
    {
        return self::summarize($this->quantities, $this->products->listarPorIds(array_keys($this->quantities)));
    }

    public function add(int $id, int $quantity): array
    {
        $current = $this->quantities[$id] ?? 0;
        if ($quantity < 1 || $quantity > PHP_INT_MAX - $current) {
            throw new DomainException('Informe uma quantidade inteira positiva dentro do estoque.');
        }

        return $this->change($id, $current + $quantity);
    }

    public function update(int $id, int $quantity): array
    {
        $this->quantityOf($id);

        return $this->change($id, $quantity);
    }

    public function increase(int $id): array
    {
        $this->quantityOf($id);

        return $this->add($id, 1);
    }

    public function decrease(int $id): array
    {
        return $this->change($id, $this->quantityOf($id) - 1, limitToStock: true);
    }

    public function remove(int $id): array
    {
        $this->quantityOf($id);
        $candidate = $this->quantities;
        unset($candidate[$id]);
        $state = self::summarize($candidate, $this->products->listarPorIds(array_keys($candidate)));
        $this->quantities = $candidate;

        return $state;
    }

    public function clear(): array
    {
        $this->quantities = [];

        return self::summarize([], []);
    }

    private function quantityOf(int $id): int
    {
        return $this->quantities[$id] ?? throw new DomainException('O produto não está na sacola.');
    }

    private function change(int $id, int $quantity, bool $limitToStock = false): array
    {
        if ($id < 1 || $quantity < 1) {
            throw new DomainException('Informe um produto válido e uma quantidade inteira positiva.');
        }

        $candidate = $this->quantities;
        $candidate[$id] = $quantity;
        $products = $this->products->listarPorIds(array_keys($candidate));
        $product = $products[$id] ?? null;
        $stock = (int) ($product['estoque'] ?? 0);
        $candidate[$id] = $limitToStock && $stock > 0 ? min($quantity, $stock) : $quantity;
        $state = self::summarize($candidate, $products);

        if ($state['items'][$id]['problem'] !== '') {
            throw new DomainException($state['items'][$id]['problem']);
        }
        if ($state['total'] === null) {
            throw new DomainException('O total excede o limite de cálculo da sacola.');
        }

        $this->quantities = $candidate;

        return $state;
    }

    public static function summarize(array $quantities, array $products): array
    {
        $items = [];
        $total = 0;
        foreach ($quantities as $id => $quantity) {
            $product = $products[$id] ?? null;
            $stock = (int) ($product['estoque'] ?? 0);
            $unit = $product === null ? null : priceInCents($product['preco']);
            $active = (bool) ($product['ativo'] ?? false);
            $problem = match (true) {
                !$active => 'Produto indisponível para compra.',
                $stock === 0 => 'Produto sem estoque.',
                $quantity > $stock => "Estoque disponível: $stock. Diminua a quantidade.",
                default => '',
            };

            $subtotal = null;
            if ($problem === '') {
                if ($unit > intdiv(PHP_INT_MAX, $quantity)) {
                    $total = null;
                } else {
                    $subtotal = $unit * $quantity;
                    $total = $total !== null && $subtotal <= PHP_INT_MAX - $total ? $total + $subtotal : null;
                }
            }

            $items[$id] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit' => $unit,
                'subtotal' => $subtotal,
                'problem' => $problem,
                'canIncrease' => $active && $quantity < $stock,
                'canDecrease' => $active && $stock > 0 && $quantity > 1,
            ];
        }

        return ['items' => $items, 'total' => $total, 'count' => self::count($quantities)];
    }
}
