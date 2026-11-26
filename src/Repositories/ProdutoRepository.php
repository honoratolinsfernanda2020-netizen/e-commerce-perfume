<?php

declare(strict_types=1);

final class ProdutoRepository
{
    private const CAMPOS = 'p.id, p.slug, p.nome, p.descricao, p.preco, p.estoque, p.imagem, p.imagem_alternativa, p.ativo, p.categoria_id';
    private const PRODUTOS = 'SELECT ' . self::CAMPOS . ', c.slug AS categoria, c.nome AS categoria_nome
                              FROM produtos p JOIN categorias c ON c.id = p.categoria_id';
    private const CATALOGO = self::PRODUTOS . ' WHERE p.ativo = 1';

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listarAtivos(string $categoria = '', string $nome = ''): array
    {
        return $this->listar($categoria, $nome, true);
    }

    public function listarAdmin(string $categoria = '', string $nome = ''): array
    {
        return $this->listar($categoria, $nome, false);
    }

    private function listar(string $categoria, string $nome, bool $somenteAtivos): array
    {
        $sql = $somenteAtivos ? self::CATALOGO : self::PRODUTOS . ' WHERE 1 = 1';
        $params = [];
        if ($categoria !== '') {
            $sql .= ' AND c.slug = :categoria';
            $params['categoria'] = $categoria;
        }
        if ($nome !== '') {
            $sql .= " AND p.nome LIKE :nome ESCAPE '!'";
            $params['nome'] = '%' . strtr($nome, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        }

        $statement = $this->pdo->prepare($sql . ' ORDER BY p.ordem_vitrine, p.id');
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function indicadores(int $limiteEstoque): array
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) AS total, COUNT(CASE WHEN ativo = 1 THEN 1 END) AS ativos,
                    COUNT(CASE WHEN ativo = 1 AND estoque <= ? THEN 1 END) AS baixos FROM produtos'
        );
        $statement->execute([$limiteEstoque]);

        return $statement->fetch();
    }

    public function salvar(?int $id, array $data): int
    {
        if ($id === null) {
            $sql = 'INSERT INTO produtos (nome, slug, descricao, categoria_id, preco, estoque, imagem, imagem_alternativa)
                    VALUES (:nome, :slug, :descricao, :categoria_id, :preco, :estoque, :imagem, :imagem_alternativa)';
        } else {
            $data['id'] = $id;
            $sql = 'UPDATE produtos SET nome = :nome, descricao = :descricao, categoria_id = :categoria_id,
                    preco = :preco, estoque = :estoque, imagem = :imagem, imagem_alternativa = :imagem_alternativa
                    WHERE id = :id';
        }
        $this->pdo->prepare($sql)->execute($data);

        return $id ?? (int) $this->pdo->lastInsertId();
    }

    public function definirAtivo(int $id, bool $ativo): void
    {
        $this->pdo->prepare('UPDATE produtos SET ativo = ? WHERE id = ?')->execute([(int) $ativo, $id]);
    }

    public function encontrarAtivo(string $slug): ?array
    {
        $statement = $this->pdo->prepare(self::CATALOGO . ' AND p.slug = :slug');
        $statement->execute(['slug' => $slug]);

        return $statement->fetch() ?: null;
    }

    public function listarPorIds(array $ids, bool $bloquear = false): array
    {
        if ($ids === []) {
            return [];
        }

        $parameters = implode(', ', array_fill(0, count($ids), '?'));
        $sql = 'SELECT ' . self::CAMPOS . " FROM produtos p WHERE p.id IN ($parameters) ORDER BY p.id";
        $statement = $this->pdo->prepare($sql . ($bloquear ? ' FOR UPDATE' : ''));
        $statement->execute($ids);

        return $statement->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
    }

    public function baixarEstoque(int $id, int $quantidade): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE produtos SET estoque = estoque - :baixa WHERE id = :id AND ativo = 1 AND estoque >= :minimo'
        );
        $statement->execute(['baixa' => $quantidade, 'id' => $id, 'minimo' => $quantidade]);

        return $statement->rowCount() === 1;
    }
}
