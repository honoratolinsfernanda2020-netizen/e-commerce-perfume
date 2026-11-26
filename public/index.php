<?php

declare(strict_types=1);

if (!empty($_SERVER['PATH_INFO'])) {
    http_response_code(404);
    exit('Página não encontrada.');
}

$root = dirname(__DIR__);
$views = $root . '/src/Views';
require $root . '/src/Support/catalog.php';
require $views . '/icon.php';

$title = 'Maison Rosée — Perfumes de luxo';
$storefront = $useComponentStyles = true;
$categoryIcons = ['floral' => 'flower', 'doce' => 'sweet', 'amadeirado' => 'wood', 'exclusivos' => 'gem'];
$categorySlug = catalogSlug($_GET['categoria'] ?? null);
$searchTerm = catalogSearch($_GET['q'] ?? null);
$catalogFailed = false;
$categories = $products = [];
$campaignImage = '';

try {
    $pdo = catalogConnection();
    $repository = new ProdutoRepository($pdo);
    $categories = (new CategoriaRepository($pdo))->listar();
    $products = $repository->listarAtivos($categorySlug, $searchTerm);
    $campaign = $repository->encontrarAtivo('rosee-signature');
    $campaignImage = productImageUrl($campaign['imagem'] ?? null);
} catch (RuntimeException $error) {
    catalogUnavailable($error);
    $catalogFailed = true;
}

$hasFilters = $categorySlug !== '' || $searchTerm !== '';
$count = count($products);
$catalogStatus = match (true) {
    $catalogFailed => 'O catálogo está temporariamente indisponível.',
    $count === 0 && $hasFilters => 'Nenhum perfume encontrado.',
    $count === 0 => 'Nenhum perfume disponível no momento.',
    $count === 1 => '1 perfume',
    default => "$count perfumes",
};
if (!$catalogFailed && $count > 0 && $searchTerm !== '') {
    $catalogStatus .= " para “$searchTerm”";
}
require $views . '/head.php';
?>
<body class="storefront" id="inicio">
    <?php require $views . '/header.php'; ?>
    <main id="conteudo" tabindex="-1">
        <section class="campaign" aria-labelledby="campanha-titulo">
            <img class="campaign__landscape" src="/assets/img/campanhas/paisagem-0.jpg" width="941" height="1672" alt="">
            <img class="campaign__model" src="/assets/img/campanhas/woman.jpg" width="1199" height="1312" alt="Modelo da campanha Maison Rosée, com vestido rosa e brinco dourado" fetchpriority="high">
            <?php if ($campaignImage !== ''): ?>
                <img class="campaign__bottle" src="<?= e($campaignImage) ?>" alt="">
            <?php endif; ?>
            <div class="campaign__copy">
                <h1 id="campanha-titulo">Perfumes que revelam sua <em>essência</em></h1>
                <span class="gold-ornament" aria-hidden="true"></span>
                <a class="theme-link" href="#mais-vendidos">Descobrir coleção <?= icon('arrow') ?></a>
            </div>
        </section>

        <div class="site-main container-fluid">
            <section id="categorias" aria-label="Categorias de perfume" data-categories>
                <ul class="category-list">
                    <?php foreach ($categories as $category): ?>
                        <li><mr-category-chip
                            data-category="<?= e($category['slug']) ?>"
                            icon="<?= e($categoryIcons[$category['slug']] ?? 'grid') ?>"
                            label="<?= e($category['nome']) ?>"
                            <?= $category['slug'] === $categorySlug ? 'active' : '' ?>
                        ></mr-category-chip></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section id="mais-vendidos" class="store-section" aria-labelledby="vitrine-titulo">
                <span id="favoritos" class="catalog-anchor" aria-hidden="true"></span>
                <h2 id="vitrine-titulo" class="section-heading" tabindex="-1">Mais vendidos</h2>
                <span class="gold-ornament" aria-hidden="true"></span>
                <div class="catalog-filter" data-filter <?= !$catalogFailed && !$hasFilters && $count > 0 ? 'hidden' : '' ?>>
                    <p role="status" data-filter-status><?= e($catalogStatus) ?></p>
                    <a href="/#mais-vendidos" class="theme-link" data-clear <?= !$hasFilters || $catalogFailed ? 'hidden' : '' ?>>Limpar filtros</a>
                </div>
                <div class="catalog-grid row row-cols-2 row-cols-md-3 row-cols-xl-4 g-2 g-md-3" data-catalog <?= $catalogFailed ? 'data-unavailable' : '' ?>>
                    <?php foreach ($products as $product): ?>
                        <?php require $views . '/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <noscript><p>Ative o JavaScript para ver os cards completos dos perfumes.</p></noscript>
            </section>
        </div>
    </main>
    <?php require $views . '/mobile-nav.php'; ?>
    <?php require $views . '/footer.php'; ?>
    <?php require $views . '/store-dialogs.php'; ?>
</body>
</html>
