<?php

declare(strict_types=1);

final class CategoriaRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function listar(bool $incluirInativas = false): array
    {
        $where = $incluirInativas ? '' : ' WHERE ativo = 1';

        return $this->pdo->query('SELECT id, slug, nome, ativo FROM categorias' . $where . ' ORDER BY ordem_vitrine, nome')->fetchAll();
    }

    public function encontrar(int $id, bool $bloquear = false): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, slug, nome, ativo FROM categorias WHERE id = ?' . ($bloquear ? ' FOR UPDATE' : ''));
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public function salvar(?int $id, string $nome, string $slug): void
    {
        if ($id === null) {
            $this->pdo->prepare('INSERT INTO categorias (nome, slug) VALUES (?, ?)')->execute([$nome, $slug]);
        } else {
            $this->pdo->prepare('UPDATE categorias SET nome = ? WHERE id = ?')->execute([$nome, $id]);
        }
    }

    public function temProdutos(int $id): bool
    {
        $statement = $this->pdo->prepare('SELECT 1 FROM produtos WHERE categoria_id = ? LIMIT 1');
        $statement->execute([$id]);

        return $statement->fetchColumn() !== false;
    }

    public function definirAtiva(int $id, bool $ativa): void
    {
        $this->pdo->prepare('UPDATE categorias SET ativo = ? WHERE id = ?')->execute([(int) $ativa, $id]);
    }
}
