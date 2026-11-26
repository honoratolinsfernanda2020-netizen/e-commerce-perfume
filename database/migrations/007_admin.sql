ALTER TABLE categorias
    ADD COLUMN IF NOT EXISTS ativo BOOLEAN NOT NULL DEFAULT TRUE;

ALTER TABLE pedido_itens
    ADD COLUMN IF NOT EXISTS produto_nome VARCHAR(150) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS produto_imagem VARCHAR(255) DEFAULT NULL;

UPDATE pedido_itens i
JOIN produtos p ON p.id = i.produto_id
SET i.produto_nome = COALESCE(i.produto_nome, p.nome),
    i.produto_imagem = COALESCE(i.produto_imagem, p.imagem)
WHERE i.produto_nome IS NULL OR i.produto_imagem IS NULL;
