import './controls.js';

const brl = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

function element(tag, className) {
    const node = document.createElement(tag);
    node.className = className;
    return node;
}

function imageSource(value) {
    if (!value) {
        return '';
    }

    try {
        const url = new URL(value, document.baseURI);
        if (url.origin === location.origin && url.pathname.startsWith('/assets/img/')) {
            return url.href;
        }
    } catch {
        return '';
    }

    return '';
}

class MrProductCard extends HTMLElement {
    static observedAttributes = [
        'product-id', 'name', 'description', 'price-cents', 'image-src', 'image-alt',
        'unavailable', 'favorite', 'wide-image-src', 'detail-href', 'stock-label',
    ];

    constructor() {
        super();
        this.card = element('article', 'mr-product');
        const media = element('div', 'mr-product__media');
        const body = element('div', 'mr-product__body');
        const picture = document.createElement('picture');
        this.wideImage = document.createElement('source');
        this.wideImage.media = '(min-width: 768px)';
        this.image = document.createElement('img');
        this.image.loading = 'lazy';
        this.image.decoding = 'async';
        picture.append(this.wideImage, this.image);
        this.fallback = element('span', 'mr-product__fallback');
        this.fallback.textContent = 'Imagem indisponível';
        this.favoriteButton = element('mr-icon-button', 'mr-product__favorite');
        this.favoriteButton.setAttribute('icon', 'heart');
        this.favoriteButton.setAttribute('toggle', '');

        this.nameHeading = element('h3', 'mr-product__name');
        this.detailLink = document.createElement('a');
        this.description = element('p', 'mr-product__description');
        this.price = element('p', 'mr-product__price');
        this.stock = document.createElement('mr-badge');
        this.buyButton = document.createElement('mr-button');
        this.buyButton.setAttribute('icon', 'bag');

        media.append(picture, this.fallback, this.favoriteButton);
        body.append(this.nameHeading, this.description, this.price, this.stock, this.buyButton);
        this.card.append(media, body);

        this.image.addEventListener('error', () => this.showFallback(true));
        this.image.addEventListener('load', () => this.showFallback(false));
        this.favoriteButton.addEventListener('click', () => {
            if (!this.productId) {
                return;
            }
            const favorite = this.toggleAttribute('favorite');
            this.emit('mr:favorite-change', { productId: this.productId, favorite });
        });
        this.buyButton.addEventListener('click', () => {
            if (this.canBuy) {
                this.emit('mr:add-to-cart', { productId: this.productId, quantity: 1 });
            }
        });
    }

    connectedCallback() {
        this.append(this.card);
        this.render();
    }

    attributeChangedCallback() {
        this.render();
    }

    get productId() {
        return this.getAttribute('product-id')?.trim() ?? '';
    }

    get priceCents() {
        const raw = this.getAttribute('price-cents');
        const cents = /^\d+$/.test(raw ?? '') ? Number(raw) : NaN;
        return Number.isSafeInteger(cents) ? cents : null;
    }

    get canBuy() {
        return Boolean(this.productId) && this.priceCents !== null && !this.hasAttribute('unavailable');
    }

    showFallback(show) {
        this.image.hidden = show;
        this.fallback.hidden = !show;
    }

    renderName(name) {
        const href = this.getAttribute('detail-href');
        if (/^\/produto\.php\?slug=[a-z0-9]+(?:-[a-z0-9]+)*$/.test(href ?? '')) {
            this.detailLink.href = href;
            this.detailLink.textContent = name;
            if (this.detailLink.parentNode !== this.nameHeading) {
                this.nameHeading.replaceChildren(this.detailLink);
            }
        } else {
            this.nameHeading.textContent = name;
        }
    }

    render() {
        const name = this.getAttribute('name')?.trim() || 'Perfume';
        const price = this.priceCents;
        const inStock = !this.hasAttribute('unavailable');
        this.renderName(name);
        this.description.textContent = this.getAttribute('description') ?? '';
        this.description.hidden = !this.description.textContent;
        this.price.textContent = price === null ? 'Preço indisponível' : brl.format(price / 100);
        this.stock.setAttribute('label', this.getAttribute('stock-label') || (inStock ? 'Em estoque' : 'Indisponível'));
        this.stock.setAttribute('variant', inStock ? 'stock' : 'sold-out');
        this.buyButton.setAttribute('label', 'Comprar');
        this.buyButton.toggleAttribute('disabled', !this.canBuy);
        this.favoriteButton.setAttribute('aria-label', `Favoritar ${name}`);
        this.favoriteButton.toggleAttribute('active', this.hasAttribute('favorite'));
        this.favoriteButton.toggleAttribute('disabled', !this.productId);

        const src = imageSource(this.getAttribute('image-src'));
        const wideSrc = src ? imageSource(this.getAttribute('wide-image-src')) : '';
        const currentWideSrc = this.wideImage.getAttribute('srcset') ?? '';
        if (wideSrc !== currentWideSrc) {
            if (wideSrc) {
                this.wideImage.srcset = wideSrc;
            } else {
                this.wideImage.removeAttribute('srcset');
            }
        }
        this.image.alt = this.getAttribute('image-alt')?.trim() || `Frasco de ${name}`;
        const currentSrc = this.image.getAttribute('src') ?? '';
        if (src !== currentSrc) {
            if (src) {
                this.image.src = src;
            } else {
                this.image.removeAttribute('src');
            }
        }
        if (!src || src !== currentSrc || wideSrc !== currentWideSrc) {
            this.showFallback(!src);
        }
    }

    emit(type, detail) {
        this.dispatchEvent(new CustomEvent(type, { detail, bubbles: true, composed: true }));
    }
}

customElements.define('mr-product-card', MrProductCard);

export function createProductCard(product, imageSrc = product.imageSrc) {
    const card = document.createElement('mr-product-card');
    for (const [key, value] of Object.entries({
        'product-id': product.id,
        name: product.name,
        description: product.description,
        'price-cents': product.priceCents,
        'image-src': imageSrc,
    })) {
        card.setAttribute(key, value);
    }
    card.toggleAttribute('unavailable', Boolean(product.unavailable));
    return card;
}
