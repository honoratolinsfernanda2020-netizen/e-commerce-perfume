<?php

declare(strict_types=1);

final class UsuarioRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function cadastrarCliente(string $nome, string $email, string $hash): bool
    {
        return $this->inserir($nome, $email, $hash, 'cliente');
    }

    public function criarAdministrador(string $nome, string $email, string $hash): bool
    {
        return $this->inserir($nome, $email, $hash, 'admin');
    }

    private function inserir(string $nome, string $email, string $hash, string $perfil): bool
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO usuarios (nome, email, password_hash, perfil) VALUES (:nome, :email, :hash, :perfil)'
        );

        try {
            $statement->execute(['nome' => $nome, 'email' => $email, 'hash' => $hash, 'perfil' => $perfil]);
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) {
                return false;
            }
            throw $error;
        }

        return true;
    }

    public function encontrarPorEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, perfil, password_hash FROM usuarios WHERE email = :email');
        $statement->execute(['email' => $email]);

        return $statement->fetch() ?: null;
    }

    public function encontrarPorId(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, nome, email, perfil FROM usuarios WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }
}
