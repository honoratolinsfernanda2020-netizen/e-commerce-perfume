# Maison Rosée

> **Vai avaliar o projeto?** Veja o [guia rápido com banco de demonstração e capturas das telas](README_DEMONSTRACAO.md).

Projeto escolar de e-commerce de perfumes com catálogo dinâmico, conta de cliente, sacola, checkout simulado e painel administrativo. Usa PHP 8.5 puro, MariaDB com PDO, HTML5, CSS3, Bootstrap 5 e JavaScript nativo com Web Components.

## Executar localmente

Use PHP 8.5 com `pdo_mysql` e um serviço MariaDB ativo. Abra o PowerShell na raiz do projeto. Em uma instalação limpa, crie um banco e importe o esquema e a carga inicial com uma conta que tenha permissão para criar tabelas e inserir dados.

```powershell
$maria = 'mariadb' # Use o caminho completo de mariadb.exe se estiver fora do PATH.
$adminBanco = Read-Host 'Usuário MariaDB para a instalação'
& $maria -h 127.0.0.1 -P 3306 -u $adminBanco -p --execute="CREATE DATABASE maison_rosee CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
& $maria -h 127.0.0.1 -P 3306 -u $adminBanco -p --default-character-set=utf8mb4 --abort-source-on-error --database=maison_rosee --execute="SOURCE database/schema.sql"
& $maria -h 127.0.0.1 -P 3306 -u $adminBanco -p --default-character-set=utf8mb4 --abort-source-on-error --database=maison_rosee --execute="SOURCE database/seed.sql"
```

O esquema e a carga inicial podem ser reaplicados ao banco desta fase. A carga mantém os valores dos registros que já têm o mesmo slug. Para usar um banco com tabelas preexistentes, confira a estrutura antes de importar.

Se o cliente Windows retornar `ERROR 2026` por falta de credenciais TLS na conexão local, acrescente `--skip-ssl` aos três comandos com host `127.0.0.1`.

Crie o arquivo de configuração se ele ainda estiver ausente.

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Preencha `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` e `DB_PASSWORD` no `.env`. Preserve as configurações já existentes. A conta do aplicativo precisa de `SELECT` em `categorias` e `produtos` para a vitrine e de `SELECT` e `INSERT` em `usuarios` para a autenticação. As variáveis de processo têm prioridade sobre o arquivo.

```powershell
php --ri pdo_mysql
php -S localhost:8000 -t public
```

- [Página inicial](http://localhost:8000/)
- [Detalhe de Rosa Velours](http://localhost:8000/produto.php?slug=rosa-velours)
- [Cadastro](http://localhost:8000/cadastro.php), [login](http://localhost:8000/login.php) e [minha conta](http://localhost:8000/conta.php)
- [Galeria de componentes](http://localhost:8000/dev/componentes.php)

A variável `APP_ENV` do processo tem prioridade sobre o arquivo `.env`. A galeria retorna HTTP 404 quando o valor efetivo é diferente de `local` ou está ausente. O arquivo local fica na raiz do projeto, fora da pasta servida `public/`.

O Bootstrap 5.3.9 está incluído como CSS, com licença MIT. A aplicação usa JavaScript nativo e funciona com os arquivos locais. [Documentação do Bootstrap](https://getbootstrap.com/docs/5.3/getting-started/introduction/) · [Licença incluída](public/assets/css/bootstrap.LICENSE.txt)

O [registro de progresso](docs/PROGRESSO.md) lista os testes executados e o estado da fase.

Em um banco de teste com a carga inicial, execute `php tests/catalogo.php`. O teste usa a conexão configurada no ambiente e faz apenas leituras. A galeria de componentes usa seus exemplos locais e abre com `APP_ENV=local` mesmo sem conexão com o banco.

## Autenticação

A Fase 4 usa a tabela `usuarios` da Fase 3. Se o esquema já está instalado, basta manter a conexão configurada com os privilégios acima. O cadastro público cria clientes. A página `/conta.php` requer login e `/admin/` requer perfil de administrador.

Crie um administrador de demonstração pelo terminal local.

```powershell
php scripts/criar-admin.php
```

Informe um nome e um e-mail ainda não utilizado. O script gera uma senha aleatória, mostra-a uma vez após a gravação e persiste apenas o hash. Use o e-mail e a senha gerada para entrar em `/login.php`.

Para testar a autenticação, aponte o servidor PHP e o terminal de teste para o mesmo banco local descartável com sufixo _teste, com o esquema e a carga inicial do projeto. O teste cadastra um usuário temporário nesse banco.

```powershell
php tests/autenticacao.php http://localhost:8000
```

## Sacola

Na vitrine ou no detalhe de um perfume, clique em **Comprar**. Abra a sacola pelo ícone no cabeçalho ou pela navegação móvel. Use **+** e **−** para ajustar as quantidades, **Remover** para tirar um perfume ou **Esvaziar** para limpar a sacola.

A sacola funciona para visitantes e clientes. Recarregar a página e entrar na conta preservam os itens da sessão. Sair encerra essa sessão. O total inclui os itens que continuam ativos e com estoque suficiente.

Para executar a suíte do carrinho, use o servidor PHP e o terminal de teste com o mesmo banco local descartável com sufixo _teste e a carga inicial. O teste cria um cliente temporário.

```powershell
php tests/carrinho.php http://localhost:8000
```

Para incluir o cenário de produto inativo, informe o ID de um produto inativo com estoque positivo na variável de processo `MR_TEST_INACTIVE_PRODUCT_ID` do terminal de teste.

## Checkout simulado

Para um banco instalado antes da Fase 6, execute a migração com uma conta MariaDB que tenha permissão de alterar a tabela `pedidos`. Use o banco apontado pelo `DB_NAME` e as opções de host e porta da instalação.

```powershell
& $maria -h 127.0.0.1 -P 3306 -u $adminBanco -p --database=maison_rosee --abort-source-on-error --execute="SOURCE database/migrations/006_checkout.sql"
```

Uma instalação nova já inclui a alteração no `schema.sql`. Para o checkout, a conta do aplicativo também precisa de `SELECT` e `INSERT` em `pedidos` e `pedido_itens`, além de `UPDATE (estoque)` em `produtos`.

Adicione um perfume à sacola, escolha **Finalizar compra** e entre na conta. Confira o resumo e confirme com **PIX**, **Boleto** ou **Cartão de crédito**. Cada botão conclui o pagamento fictício. A confirmação mostra os itens, e o histórico fica em **Minha conta → Meus pedidos**.

Para executar `php tests/checkout.php http://localhost:8000`, aponte o aplicativo e o terminal para o mesmo banco descartável com nome terminado em `_teste`. Informe `MR_CHECKOUT_TEST_ADMIN_USER` e `MR_CHECKOUT_TEST_ADMIN_PASSWORD` no ambiente de teste. Essa conta deve conseguir alterar preço e estoque e criar um trigger temporário para verificar o rollback.

## Administração

Em instalações que já passaram pela Fase 6, aplique a migração `007_admin.sql` antes de abrir o painel. Use as opções do MariaDB da sua instalação. Uma instalação nova já inclui as colunas no `schema.sql`.

```powershell
& $maria -h 127.0.0.1 -P 3306 -u $adminBanco -p --database=maison_rosee --abort-source-on-error --execute="SOURCE database/migrations/007_admin.sql"
```

A conta MariaDB do aplicativo precisa de `SELECT`, `INSERT` e `UPDATE` em `categorias` e `produtos`, além das permissões da Fase 6. A conta que aplica a migração precisa conseguir adicionar colunas e preencher os novos campos em `pedido_itens`.

Execute `php scripts/criar-admin.php` se precisar de um administrador local. Guarde a senha gerada, execute `php -S localhost:8000 -t public` e entre em [Administração](http://localhost:8000/admin/). Use **Produtos** para cadastrar, editar e desativar perfumes, **Categorias** para organizar o catálogo e **Pedidos** para consultar compras simuladas. O formulário lista as fotos compatíveis já presentes no acervo.

O painel considera baixo o estoque de perfumes ativos com até cinco unidades. Produtos desativados deixam de aparecer na loja e podem ser reativados. Para desativar uma categoria, primeiro mova os produtos vinculados. Pedidos novos guardam nome, imagem, preço e quantidade de cada item. A migração preenche nome e imagem dos itens antigos usando o catálogo disponível no momento da aplicação.

Para rodar `php tests/admin.php http://localhost:8000`, conecte a aplicação e o teste ao mesmo banco local descartável com sufixo `_teste`, com schema e carga inicial. Crie um administrador de teste nesse banco e informe `MR_TEST_ADMIN_EMAIL` e `MR_TEST_ADMIN_SENHA` no terminal do teste.

## Validação e entrega

O [roteiro de testes](docs/TESTES.md) explica como preparar um banco isolado e reproduzir as verificações. A [matriz de requisitos](docs/RELATORIO_FINAL.md) registra as evidências e pendências da entrega. A [documentação dos componentes](docs/COMPONENTES.md) descreve os contratos usados na loja.

1. Localize a cópia de trabalho que contém os commits reais do projeto. Confira `git rev-parse --show-toplevel`, `git status --short --ignored` e `git log --oneline --all`.
2. Revise `git ls-files` e `git log --all --name-only --format=` antes de publicar. Confira especialmente credenciais, logs e backups, inclusive em commits antigos. Use `git add --dry-run .` para revisar os arquivos candidatos. Se houver um segredo no histórico, revogue-o e avalie a limpeza antes de publicar.
3. Se esta pasta for a única cópia e o professor aceitar a entrega sem histórico incremental, inicialize o Git com `git init -b main` após autorização. Registre o estado atual como um único snapshot datado do momento real. Confira `git diff --cached --name-only` e `git diff --cached` antes do commit.
4. Com autorização para publicar, vincule o repositório GitHub da disciplina com `git remote add origin <URL>` se ainda não houver um remoto. Confira `git remote -v` e envie a branch com `git push -u origin main` se a branch de entrega for `main`. Abra o link no GitHub e confira se o README, os SQL e as imagens estão disponíveis para o professor.
