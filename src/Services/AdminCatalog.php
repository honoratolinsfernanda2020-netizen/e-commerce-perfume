<?php

declare(strict_types=1);

final class AdminCatalog
{
    public const LOW_STOCK = 5;
    public const MAX_STOCK = 4_294_967_295;

    private readonly ProdutoRepository $products;
    private readonly CategoriaRepository $categories;

    public function __construct(private readonly PDO $pdo)
    {
        $this->products = new ProdutoRepository($pdo);
        $this->categories = new CategoriaRepository($pdo);
    }

    public static function images(): array
    {
        static $images;
        if ($images !== null) {
            return $images;
        }
        $images = [];
        $directory = dirname(__DIR__, 2) . '/public/assets/img/produtos';
        foreach (glob($directory . '/*') ?: [] as $file) {
            $name = basename($file);
            $relative = 'assets/img/produtos/' . $name;
            if (productImageUrl($relative) === '' || !is_file($file) || is_link($file)) {
                continue;
            }
            $type = @getimagesize($file)[2] ?? null;
            $expected = match (strtolower(pathinfo($name, PATHINFO_EXTENSION))) {
                'jpg', 'jpeg' => IMAGETYPE_JPEG,
                'png' => IMAGETYPE_PNG,
                'webp' => IMAGETYPE_WEBP,
                default => IMAGETYPE_AVIF,
            };
            if ($type === $expected) {
                $images[$relative] = $name;
            }
        }

        return $images;
    }

    public function saveProduct(?int $id, array $fields): void
    {
        self::validateName($fields['nome'], 150);
        if (strlen($fields['descricao']) > 65_535 || !preg_match('/\A.{1,10000}\z/us', $fields['descricao']) || str_contains($fields['descricao'], "\0")) {
            throw new DomainException('Informe uma descrição de até 10.000 caracteres.');
        }
        if (!preg_match('/\A([0-9]{1,8})(?:[,.]([0-9]{1,2}))?\z/', $fields['preco'], $price)) {
            throw new DomainException('Informe um preço positivo, como 459,90.');
        }
        $cents = (int) $price[1] * 100 + (int) str_pad($price[2] ?? '', 2, '0');
        if ($cents === 0) {
            throw new DomainException('O preço deve ser positivo.');
        }
        $stock = self::stock($fields['estoque']);
        $originalStock = $id === null ? null : self::stock($fields['estoque_anterior']);
        $category = cartPositiveInt($fields['categoria_id'], 'Selecione uma categoria válida.');
        $images = self::images();
        if (!isset($images[$fields['imagem']]) || ($fields['imagem_alternativa'] !== '' && !isset($images[$fields['imagem_alternativa']]))) {
            throw new DomainException('Selecione uma imagem válida do acervo.');
        }

        $data = [
            'nome' => $fields['nome'],
            'descricao' => $fields['descricao'],
            'preco' => centsToDecimal($cents),
            'estoque' => $stock,
            'categoria_id' => $category,
            'imagem' => $fields['imagem'],
            'imagem_alternativa' => $fields['imagem_alternativa'] === '' ? null : $fields['imagem_alternativa'],
        ];
        if ($id === null) {
            $data['slug'] = self::slug($fields['nome'], 120);
        }
        $this->transaction(function () use ($id, $category, $originalStock, $data): void {
            $categoryRow = $this->categories->encontrar($category, bloquear: true);
            if ($categoryRow === null || !$categoryRow['ativo']) {
                throw new DomainException('Selecione uma categoria ativa.');
            }
            if ($id !== null) {
                $current = $this->products->listarPorIds([$id], bloquear: true)[$id] ?? null;
                if ($current === null) {
                    throw new DomainException('Produto não encontrado.');
                }
                if ((int) $current['estoque'] !== $originalStock) {
                    if ($data['estoque'] !== $originalStock) {
                        throw new DomainException('O estoque mudou. Reabra o formulário antes de alterar a quantidade.');
                    }
                    $data['estoque'] = (int) $current['estoque'];
                }
            }
            $this->products->salvar($id, $data);
        });
    }

    public function setProductActive(int $id, bool $active): void
    {
        if ($this->products->listarPorIds([$id]) === []) {
            throw new DomainException('Produto não encontrado.');
        }
        $this->products->definirAtivo($id, $active);
    }

    public function saveCategory(?int $id, string $name): void
    {
        self::validateName($name, 100);
        if ($id !== null && $this->categories->encontrar($id) === null) {
            throw new DomainException('Categoria não encontrada.');
        }
        $this->categories->salvar($id, $name, $id === null ? self::slug($name, 100) : '');
    }

    public function setCategoryActive(int $id, bool $active): void
    {
        $this->transaction(function () use ($id, $active): void {
            if ($this->categories->encontrar($id, bloquear: true) === null) {
                throw new DomainException('Categoria não encontrada.');
            }
            if (!$active && $this->categories->temProdutos($id)) {
                throw new DomainException('Mova os produtos vinculados antes de desativar esta categoria.');
            }
            $this->categories->definirAtiva($id, $active);
        });
    }

    private static function validateName(string $name, int $max): void
    {
        if (!preg_match('/\A[^\p{C}]{1,' . $max . '}\z/u', $name)) {
            throw new DomainException("Informe um nome com até $max caracteres.");
        }
    }

    private static function stock(string $value): int
    {
        $stock = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => self::MAX_STOCK]]);
        if ($stock === false || !preg_match('/\A[0-9]+\z/', $value)) {
            throw new DomainException('Informe um estoque inteiro entre 0 e 4.294.967.295.');
        }

        return $stock;
    }

    private static function slug(string $name, int $max): string
    {
        $ascii = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT', $name) : false;
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($ascii === false ? $name : $ascii)), '-');

        return $slug === '' ? 'item-' . bin2hex(random_bytes(6)) : rtrim(substr($slug, 0, $max), '-');
    }

    private function transaction(callable $work): void
    {
        $this->pdo->beginTransaction();
        try {
            $work();
            $this->pdo->commit();
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }
}
