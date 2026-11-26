ALTER TABLE pedidos
    ADD COLUMN IF NOT EXISTS checkout_token CHAR(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    ADD UNIQUE INDEX IF NOT EXISTS uq_pedidos_checkout (usuario_id, checkout_token);
