import { createProductCard } from '../components/product-card.js';
import { demoProducts } from '../data/demo-products.js';

const gallery = document.querySelector('.gallery');
const products = document.querySelector('[data-demo-products]');
const productStatus = document.querySelector('[data-product-status]');

for (const product of demoProducts) {
    products.append(createProductCard(product));
}
for (const product of demoProducts.filter(({ alternateImageSrc }) => alternateImageSrc)) {
    products.append(createProductCard(product, product.alternateImageSrc));
}

products.addEventListener('mr:add-to-cart', ({ target, detail }) => {
    productStatus.textContent = `Evento de compra: ${target.getAttribute('name')}, quantidade ${detail.quantity}.`;
});

products.addEventListener('mr:favorite-change', ({ target, detail }) => {
    for (const card of products.children) {
        if (card.getAttribute('product-id') === detail.productId) {
            card.toggleAttribute('favorite', detail.favorite);
        }
    }
    const action = detail.favorite ? 'Favorito marcado' : 'Favorito removido';
    productStatus.textContent = `${action}: ${target.getAttribute('name')}.`;
});

gallery.addEventListener('click', (event) => {
    const example = event.target.closest('button')?.closest('[data-demo-action]');
    if (!example) {
        return;
    }

    const section = example.closest('section');
    const status = section.querySelector('[role="status"]');
    switch (example.dataset.demoAction) {
        case 'loading':
            example.setAttribute('loading', '');
            status.textContent = 'Carregando demonstração…';
            window.setTimeout(() => {
                example.removeAttribute('loading');
                status.textContent = 'Demonstração concluída.';
            }, 900);
            break;
        case 'icon-toggle':
            status.textContent = example.toggleAttribute('active') ? 'Ícone ativo.' : 'Ícone inativo.';
            break;
        case 'category':
            for (const chip of section.querySelectorAll('mr-category-chip')) {
                chip.toggleAttribute('active', chip === example);
            }
            status.textContent = `Categoria selecionada: ${example.getAttribute('label')}.`;
            break;
        default:
            status.textContent = 'Ação de demonstração acionada.';
    }
});
