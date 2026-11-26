SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO categorias (slug, nome, ordem_vitrine)
VALUES
    ('floral', 'Floral', 1),
    ('doce', 'Doce', 2),
    ('amadeirado', 'Amadeirado', 3),
    ('exclusivos', 'Exclusivos', 4)
ON DUPLICATE KEY UPDATE id = categorias.id;

INSERT INTO produtos (categoria_id, slug, nome, descricao, preco, estoque, imagem, imagem_alternativa, ordem_vitrine)
SELECT categorias.id, dados.slug, dados.nome, dados.descricao, dados.preco, dados.estoque,
       dados.imagem, dados.imagem_alternativa, dados.ordem_vitrine
FROM (
    SELECT 'floral' AS categoria, 'rosa-velours' AS slug, 'Rosa Velours' AS nome,
           'Floral sensual e sofisticado.' AS descricao, 459.90 AS preco, 12 AS estoque,
           'assets/img/produtos/p-1.jpg' AS imagem, 'assets/img/produtos/p-3.jpg' AS imagem_alternativa, 1 AS ordem_vitrine
    UNION ALL SELECT 'doce', 'amour-intense', 'Amour Intense', 'Doce, envolvente e marcante.', 489.90, 9, 'assets/img/produtos/p-2.jpg', NULL, 2
    UNION ALL SELECT 'floral', 'rosee-signature', 'Rosée Signature', 'Rosas frescas com fundo aveludado.', 419.90, 15, 'assets/img/produtos/p-4.jpg', NULL, 3
    UNION ALL SELECT 'exclusivos', 'noir-elegance', 'Noir Élégance', 'Orquídea e baunilha para a noite.', 529.90, 6, 'assets/img/produtos/p-5.jpg', NULL, 4
    UNION ALL SELECT 'doce', 'eclat-dore', 'Éclat Doré', 'Baunilha quente com toque cítrico.', 439.90, 11, 'assets/img/produtos/p-6.jpg', NULL, 5
    UNION ALL SELECT 'exclusivos', 'rouge-intensite', 'Rouge Intensité', 'Rosas vermelhas e especiarias.', 499.90, 0, 'assets/img/produtos/p-7.jpg', NULL, 6
    UNION ALL SELECT 'amadeirado', 'vert-elixir', 'Vert Élixir', 'Madeiras leves com limão fresco.', 419.90, 8, 'assets/img/produtos/p-8.jpg', NULL, 7
    UNION ALL SELECT 'amadeirado', 'bleu-minuit', 'Bleu Minuit', 'Lavanda, cítricos e fundo amadeirado.', 469.90, 10, 'assets/img/produtos/p-9.jpg', NULL, 8
) AS dados
JOIN categorias ON categorias.slug = dados.categoria
ON DUPLICATE KEY UPDATE id = produtos.id;

COMMIT;
