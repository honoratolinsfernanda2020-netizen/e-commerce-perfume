# Maison Rosée

Loja de perfumes com vitrine responsiva, sacola, compra simulada e painel para gerenciar produtos, estoque e pedidos.

[Documentação técnica completa](README_TECNICO.md)

## Instalação rápida

**Você precisa de PHP 8.5 com `pdo_mysql` e do MariaDB em execução**, com o cliente `mariadb` disponível no terminal. Execute os comandos na raiz do projeto.

### 1. Importe o banco de demonstração

```powershell
mariadb -h 127.0.0.1 -P 3306 -u root -p --default-character-set=utf8mb4 --abort-source-on-error --execute="SOURCE database/instalar-demo.sql"
```

Informe a senha do MariaDB. Use outra conta no lugar de `root` se ela for a responsável pela instalação. Esse comando cria `maison_rosee_demo`, as tabelas, quatro categorias, oito perfumes e o administrador de avaliação. Em uma nova execução, ele preserva os dados já cadastrados.

### 2. Configure o acesso ao banco

Na raiz do projeto, copie `.env.example` para `.env` se o arquivo ainda não existir. Preencha os campos abaixo com os dados da sua instalação MariaDB.

```dotenv
APP_ENV=local
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=maison_rosee_demo
DB_USER=seu_usuario_mariadb
DB_PASSWORD=sua_senha_mariadb
```

A conta MariaDB precisa ler e gravar no banco de demonstração. Use as credenciais do MariaDB no `.env`. O login do painel está abaixo.

### 3. Inicie a loja

```powershell
php -S localhost:8000 -t public
```

| Acesso | Como testar |
| --- | --- |
| [Vitrine](http://localhost:8000/) | Busque um perfume, adicione à sacola, crie uma conta de cliente e finalize uma compra simulada. |
| [Painel administrativo](http://localhost:8000/admin/) | Entre com `admin@maison.test` e a senha `MaisonDemo2026!`. Confira produtos, estoque e o pedido feito na loja. |

A conta administrativa acima é pública e serve apenas para avaliação local no banco de demonstração. Os pagamentos são simulados.

<details>
<summary>Se um comando falhar</summary>

- Se o Windows não encontrar `mariadb`, use o caminho completo de `mariadb.exe` na pasta `bin` do MariaDB. No PowerShell, coloque `&` antes do caminho entre aspas.
- Se a importação local retornar `ERROR 2026` por configuração TLS, acrescente `--skip-ssl` ao comando que usa `127.0.0.1`.
- Se o PHP indicar que falta um driver, execute `php --ri pdo_mysql` e confira se a extensão está habilitada no `php.ini` ativo.

</details>

## Telas da aplicação

### Vitrine no celular

![Vitrine mobile com campanha, categorias e perfumes](docs/imagens/loja-mobile.png)

### Checkout simulado

![Resumo da compra e opções PIX, boleto e cartão simulados](docs/imagens/checkout.png)

### Administração

![Painel com indicadores e atalhos para produtos, categorias e pedidos](docs/imagens/painel-admin.png)
