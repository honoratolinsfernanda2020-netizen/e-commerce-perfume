<?php

declare(strict_types=1);

final class PedidoRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function porTentativa(int $usuario, string $token): ?int
    {
        $statement = $this->pdo->prepare('SELECT id FROM pedidos WHERE usuario_id = ? AND checkout_token = ?');
        $statement->execute([$usuario, $token]);
        $id = $statement->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    public function criar(int $usuario, string $metodo, string $total, string $token): int
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO pedidos (usuario_id, forma_pagamento, total, status, checkout_token)
             VALUES (?, ?, ?, 'confirmado', ?)"
        );
        $statement->execute([$usuario, $metodo, $total, $token]);

        return (int) $this->pdo->lastInsertId();
    }

    public function registrarItens(int $pedido, array $items): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preco_unitario, produto_nome, produto_imagem)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        foreach ($items as $id => $item) {
            $statement->execute([
                $pedido, $id, $item['quantity'], centsToDecimal($item['unit']), $item['product']['nome'], $item['product']['imagem'],
            ]);
        }
    }

    public function doUsuario(int $usuario, ?int $pedido = null): array
    {
        return $this->consultar($usuario, $pedido, true);
    }

    public function paraAdmin(?int $pedido = null): array
    {
        return $this->consultar(null, $pedido, $pedido !== null);
    }

    public function indicadores(): array
    {
        return $this->pdo->query("SELECT COUNT(*) AS pedidos,
            COALESCE(SUM(CASE WHEN status = 'confirmado' THEN total ELSE 0.00 END), 0.00) AS vendas FROM pedidos")->fetch();
    }

    private function consultar(?int $usuario, ?int $pedido, bool $comItens): array
    {
        $sql = 'SELECT o.id, o.criado_em, o.forma_pagamento, o.total, o.status, u.nome AS cliente';
        if ($comItens) {
            $sql .= ', i.quantidade, i.preco_unitario, COALESCE(i.produto_nome, p.nome) AS nome, COALESCE(i.produto_imagem, p.imagem) AS imagem';
        }
        $sql .= ' FROM pedidos o JOIN usuarios u ON u.id = o.usuario_id';
        if ($comItens) {
            $sql .= ' LEFT JOIN pedido_itens i ON i.pedido_id = o.id LEFT JOIN produtos p ON p.id = i.produto_id';
        }
        $sql .= ' WHERE 1 = 1';
        $params = [];
        if ($usuario !== null) {
            $sql .= ' AND o.usuario_id = ?';
            $params[] = $usuario;
        }
        if ($pedido !== null) {
            $sql .= ' AND o.id = ?';
            $params[] = $pedido;
        }
        $statement = $this->pdo->prepare($sql . ' ORDER BY o.criado_em DESC, o.id DESC' . ($comItens ? ', i.produto_id' : ''));
        $statement->execute($params);
        $orders = [];
        foreach ($statement as $row) {
            $id = (int) $row['id'];
            $orders[$id] ??= [
                'id' => $id,
                'date' => $row['criado_em'],
                'method' => $row['forma_pagamento'],
                'status' => $row['status'],
                'total' => priceInCents($row['total']),
                'customer' => $row['cliente'],
                'lines' => [],
            ];
            if (($row['quantidade'] ?? null) !== null) {
                $unit = priceInCents($row['preco_unitario']);
                $quantity = (int) $row['quantidade'];
                $orders[$id]['lines'][] = [
                    'name' => $row['nome'],
                    'image' => $row['imagem'],
                    'unit' => $unit,
                    'quantity' => $quantity,
                    'subtotal' => $quantity > 0 && $unit > intdiv(PHP_INT_MAX, $quantity) ? null : $unit * $quantity,
                ];
            }
        }

        return $orders;
    }
}
