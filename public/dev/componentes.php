<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$config = require $root . '/config/bootstrap.php';

header('Cache-Control: no-store');
if ($config['app_env'] !== 'local' || !empty($_SERVER['PATH_INFO'])) {
    http_response_code(404);
    exit('Página não encontrada.');
}

$views = $root . '/src/Views';
require $views . '/icon.php';

$title = 'Galeria de componentes — Maison Rosée';
$colors = ['blush' => 'Rosa blush', 'pink' => 'Pink sofisticado', 'gold' => 'Dourado'];
$useComponentStyles = true;
require $views . '/head.php';
?>
<body>
    <?php require $views . '/header.php'; ?>
    <main id="conteudo" class="site-main gallery container-fluid" tabindex="-1">
        <p class="gallery__eyebrow">Ambiente de desenvolvimento</p>
        <h1>Galeria de componentes</h1>
        <p>Teste os componentes da Maison Rosée com dados de demonstração.</p>

        <section class="gallery__sample" aria-labelledby="botoes">
            <h2 id="botoes">Botões</h2>
            <p>Acione o botão primário para ver o carregamento temporário.</p>
            <div class="gallery__controls">
                <mr-button label="Primário" data-demo-action="loading"></mr-button>
                <mr-button label="Secundário" variant="secondary" data-demo-action="button"></mr-button>
                <mr-button label="Contorno" variant="outline" data-demo-action="button"></mr-button>
                <mr-button label="Desabilitado" disabled></mr-button>
                <mr-button label="Carregando" loading></mr-button>
            </div>
            <p class="gallery__status" role="status"></p>
        </section>

        <section class="gallery__sample" aria-labelledby="botoes-icone">
            <h2 id="botoes-icone">Botões de ícone</h2>
            <p>Use um nome acessível para cada ação. O coração alterna entre ativo e inativo.</p>
            <div class="gallery__controls">
                <mr-icon-button icon="search" aria-label="Busca de demonstração" data-demo-action="button"></mr-icon-button>
                <mr-icon-button icon="heart" aria-label="Favoritar exemplo" toggle active data-demo-action="icon-toggle"></mr-icon-button>
                <mr-icon-button icon="bag" aria-label="Sacola desabilitada" disabled></mr-icon-button>
            </div>
            <p class="gallery__status" role="status"></p>
        </section>

        <section class="gallery__sample" aria-labelledby="indicadores">
            <h2 id="indicadores">Indicadores</h2>
            <p>Use texto para comunicar destaque, estoque ou contagem.</p>
            <div class="gallery__controls">
                <mr-badge label="Destaque"></mr-badge>
                <mr-badge label="Em estoque" variant="stock"></mr-badge>
                <mr-badge label="Indisponível" variant="sold-out"></mr-badge>
                <mr-badge label="2" variant="count"></mr-badge>
            </div>
        </section>

        <section class="gallery__sample" aria-labelledby="chips">
            <h2 id="chips">Chips de categoria</h2>
            <p>Selecione uma categoria para conferir o estado ativo.</p>
            <div class="gallery__controls" role="group" aria-label="Categorias de demonstração">
                <mr-category-chip label="Floral" icon="flower" active data-demo-action="category"></mr-category-chip>
                <mr-category-chip label="Doce" icon="sweet" data-demo-action="category"></mr-category-chip>
                <mr-category-chip label="Amadeirado" icon="wood" data-demo-action="category"></mr-category-chip>
                <mr-category-chip label="Exclusivos" icon="gem" disabled></mr-category-chip>
            </div>
            <p class="gallery__status" role="status"></p>
        </section>

        <section class="store-section" aria-labelledby="cards">
            <h2 id="cards" class="section-heading">Cards de perfume</h2>
            <p>Alterne favoritos e teste o botão Comprar. Rosa Velours tem duas fotos.</p>
            <p class="gallery__status" role="status" data-product-status></p>
            <div class="gallery__products row row-cols-1 row-cols-md-3 g-2 g-sm-3 mt-1" data-demo-products></div>
        </section>

        <section class="gallery__sample" aria-labelledby="sem-foto">
            <h2 id="sem-foto">Card sem imagem</h2>
            <div class="gallery__products row row-cols-1 row-cols-md-3 g-2 g-sm-3">
                <mr-product-card name="Exemplo sem foto" unavailable></mr-product-card>
            </div>
        </section>

        <details class="gallery__sample">
            <summary>Fundação visual</summary>
            <section class="mt-3" aria-labelledby="paleta">
                <h2 id="paleta">Paleta</h2>
                <ul class="gallery__palette">
                    <?php foreach ($colors as $token => $label): ?>
                        <li><span class="gallery__swatch" style="--swatch: var(--mr-<?= $token ?>)" aria-hidden="true"></span>
                            <?= $label ?> <code>--mr-<?= $token ?></code>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
            <section class="mt-3" aria-labelledby="navegacao">
                <h2 id="navegacao">Link de destaque</h2>
                <a class="theme-link" href="#imagem">Ver espaço de imagem</a>
            </section>
            <section class="mt-3" aria-labelledby="imagem">
                <h2 id="imagem">Espaço de imagem</h2>
                <?php require $views . '/display-slots.php'; ?>
            </section>
        </details>
        <noscript><p>Ative o JavaScript para testar os componentes da galeria.</p></noscript>
    </main>
    <script type="module" src="/assets/js/pages/component-gallery.js"></script>
</body>
</html>
