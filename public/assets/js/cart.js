const feedback = document.querySelector('[data-cart-feedback]');
const content = document.querySelector('[data-cart-content]');
const links = document.querySelectorAll('[data-cart-link]');
const headers = { Accept: 'application/json' };
let pending = false;
let revision = 0;
let feedbackTimer;

function notify(message, error = false, dismiss = false) {
    window.clearTimeout(feedbackTimer);
    feedback.textContent = message;
    feedback.toggleAttribute('data-error', error);
    if (dismiss && feedback.classList.contains('cart-message--floating')) {
        feedbackTimer = window.setTimeout(() => { feedback.textContent = ''; }, 5000);
    }
}

function renderCart(data, focusId = '') {
    for (const link of links) {
        link.querySelector('mr-badge').setAttribute('label', String(data.count));
        link.setAttribute('aria-label', data.label);
    }

    if (content && typeof data.html === 'string') {
        const view = new DOMParser().parseFromString(data.html, 'text/html');
        content.replaceChildren(...view.body.childNodes);
        if (focusId) {
            const target = document.getElementById(focusId);
            (target && !target.disabled ? target : document.getElementById('cart-title')).focus({ preventScroll: true });
        }
    }
}

async function submitCart(form, submitter) {
    if (pending) {
        return;
    }

    const body = new URLSearchParams(new FormData(form, submitter));
    const component = form.matches('[data-cart-add]') ? form.parentElement.querySelector('.mr-product__body mr-button') : null;
    pending = true;
    revision += 1;
    component?.setAttribute('loading', '');
    if (submitter) {
        submitter.setAttribute('aria-busy', 'true');
    }
    notify('Atualizando a sacola…');
    try {
        const response = await fetch(form.action, { method: 'POST', headers, body });
        const data = await response.json();
        renderCart(data, submitter?.id);
        notify(data.message, !response.ok, true);
    } catch {
        notify('Não foi possível confirmar a alteração. Abra a sacola para conferir.', true);
    } finally {
        component?.removeAttribute('loading');
        submitter?.removeAttribute('aria-busy');
        pending = false;
    }
}

document.addEventListener('submit', (event) => {
    if (event.target.matches('[data-cart-form]') && typeof fetch === 'function') {
        event.preventDefault();
        submitCart(event.target, event.submitter);
    }
});

document.addEventListener('mr:add-to-cart', ({ target, detail }) => {
    const form = target.querySelector(':scope > [data-cart-add]');
    if (form) {
        form.elements.quantidade.value = detail.quantity;
        form.requestSubmit();
    }
});

window.addEventListener('pageshow', async ({ persisted }) => {
    if (!persisted || pending || typeof fetch !== 'function') {
        return;
    }
    const requestedRevision = revision;
    try {
        const response = await fetch('/carrinho.php', { headers });
        const data = await response.json();
        if (requestedRevision === revision) {
            renderCart(data);
        }
    } catch {
        // A próxima ação volta a consultar o estado na sessão.
    }
});
