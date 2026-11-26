import './components/product-card.js';
import './cart.js';

const catalog = document.querySelector('[data-catalog]');
const heading = document.querySelector('#vitrine-titulo');
const filters = document.querySelector('[data-filter]');
const status = document.querySelector('[data-filter-status]');
const clear = document.querySelector('[data-clear]');
const defaultStatus = status?.textContent;
const defaultFiltersHidden = filters?.hidden;
const defaultClearHidden = clear?.hidden;
const navigationLinks = document.querySelectorAll('[data-mobile-nav] a');
const searchForm = document.querySelector('[data-search]');
const favoriteKey = 'maison-rosee-favoritos';
const cards = [...document.querySelectorAll('mr-product-card')];
let favorites = readFavorites();

function readFavorites() {
    try {
        const ids = JSON.parse(sessionStorage.getItem(favoriteKey));
        return new Set(Array.isArray(ids) ? ids : []);
    } catch {
        return new Set();
    }
}

function syncFavorites() {
    for (const card of cards) {
        card.toggleAttribute('favorite', favorites.has(card.productId));
    }
}

function updateLocation() {
    if (!catalog) {
        return;
    }

    const hash = location.hash;
    const favoritesOnly = hash === '#favoritos';
    const current = ['#categorias', '#favoritos'].includes(hash) ? hash : '#inicio';
    for (const link of navigationLinks) {
        if (link.hash === current) {
            link.setAttribute('aria-current', 'location');
        } else {
            link.removeAttribute('aria-current');
        }
    }
    if (catalog.hasAttribute('data-unavailable')) {
        return;
    }

    if (favoritesOnly && location.search) {
        location.replace('/#favoritos');
        return;
    }

    let matches = 0;
    for (const card of cards) {
        card.hidden = favoritesOnly && !card.hasAttribute('favorite');
        matches += Number(!card.hidden);
    }
    heading.textContent = favoritesOnly ? 'Favoritos' : 'Mais vendidos';
    filters.hidden = !favoritesOnly && defaultFiltersHidden;
    clear.hidden = !favoritesOnly && defaultClearHidden;
    clear.textContent = favoritesOnly ? 'Ver toda a vitrine' : 'Limpar filtros';
    status.textContent = favoritesOnly
        ? (matches === 0 ? 'Você ainda não marcou perfumes como favoritos.' : matches + (matches === 1 ? ' perfume' : ' perfumes'))
        : defaultStatus;
}

for (const chip of document.querySelectorAll('[data-category]')) {
    chip.addEventListener('click', () => {
        const url = new URL('/#mais-vendidos', location.origin);
        const query = searchForm.elements.q.defaultValue;
        if (query) {
            url.searchParams.set('q', query);
        }
        if (!chip.hasAttribute('active')) {
            url.searchParams.set('categoria', chip.dataset.category);
        }
        location.assign(url);
    });
}

searchForm.querySelector('[data-submit-search]').addEventListener('click', () => searchForm.requestSubmit());

const newPassword = document.querySelector('[data-registration-password]');
newPassword?.addEventListener('input', () => {
    const { value, minLength, maxLength } = newPassword;
    const valid = value === '' || ([...value].length >= minLength && new TextEncoder().encode(value).length <= maxLength);
    const hint = document.getElementById(newPassword.getAttribute('aria-describedby'));
    newPassword.setCustomValidity(valid ? '' : hint.textContent);
});

for (const trigger of document.querySelectorAll('[data-dialog]')) {
    trigger.addEventListener('click', () => {
        const dialog = document.getElementById(trigger.dataset.dialog);
        dialog.showModal();
    });
}

for (const dialog of document.querySelectorAll('.store-dialog')) {
    dialog.querySelector('[data-close-dialog]').addEventListener('click', () => dialog.close());
    dialog.querySelector('nav')?.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            dialog.close();
        }
    });
}

document.addEventListener('mr:favorite-change', ({ detail, target }) => {
    if (detail.favorite) {
        favorites.add(detail.productId);
    } else {
        favorites.delete(detail.productId);
    }
    try {
        sessionStorage.setItem(favoriteKey, JSON.stringify([...favorites]));
    } catch {
        // O estado ainda funciona enquanto esta página estiver aberta.
    }
    updateLocation();
    if (target.hidden) {
        const nextFavorite = catalog.querySelector('mr-product-card:not([hidden]) .mr-product__favorite button');
        (nextFavorite ?? heading).focus();
    }
});

window.addEventListener('hashchange', updateLocation);
window.addEventListener('pageshow', ({ persisted }) => {
    if (persisted) {
        favorites = readFavorites();
        syncFavorites();
        updateLocation();
    }
});
syncFavorites();
updateLocation();
