const svgNamespace = 'http://www.w3.org/2000/svg';

class ActionControl extends HTMLElement {
    constructor() {
        super();
        this.button = document.createElement('button');
        this.button.type = 'button';

        this.icon = document.createElementNS(svgNamespace, 'svg');
        for (const [name, value] of Object.entries({
            class: 'icon', viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor',
            'stroke-width': '1.6', 'stroke-linecap': 'round', 'stroke-linejoin': 'round',
            'aria-hidden': 'true',
        })) {
            this.icon.setAttribute(name, value);
        }

        this.symbol = document.createElementNS(svgNamespace, 'use');
        this.icon.append(this.symbol);
        this.label = document.createElement('span');
        this.button.append(this.icon, this.label);
    }

    connectedCallback() {
        this.append(this.button);
        this.render();
    }

    attributeChangedCallback() {
        this.render();
    }

    render() {
        const icon = this.getAttribute('icon') ?? '';
        this.icon.classList.toggle('d-none', !icon);
        this.icon.dataset.name = icon;
        this.symbol.setAttribute('href', `/assets/img/marca/icones.svg#${encodeURIComponent(icon)}`);
        this.label.textContent = this.getAttribute('label') ?? '';
        this.button.disabled = this.hasAttribute('disabled');
    }

    renderPressed(isToggle) {
        if (isToggle) {
            this.button.setAttribute('aria-pressed', String(this.hasAttribute('active')));
        } else {
            this.button.removeAttribute('aria-pressed');
        }
    }
}

class MrButton extends ActionControl {
    static observedAttributes = ['label', 'icon', 'variant', 'disabled', 'loading'];

    constructor() {
        super();
        this.spinner = document.createElement('span');
        this.spinner.className = 'mr-action__spinner';
        this.spinner.setAttribute('aria-hidden', 'true');
        this.button.prepend(this.spinner);
        this.button.addEventListener('click', (event) => {
            if (this.hasAttribute('loading')) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        });
    }

    render() {
        super.render();
        const variant = this.getAttribute('variant');
        const loading = this.hasAttribute('loading');
        const style = ['secondary', 'outline'].includes(variant) ? variant : 'primary';
        this.button.className = `mr-action mr-action--${style}`;
        this.spinner.hidden = !loading;
        this.icon.classList.toggle('d-none', loading || !this.getAttribute('icon'));
        if (loading) {
            this.button.setAttribute('aria-busy', 'true');
            this.button.setAttribute('aria-disabled', 'true');
        } else {
            this.button.removeAttribute('aria-busy');
            this.button.removeAttribute('aria-disabled');
        }
    }
}

class MrIconButton extends ActionControl {
    static observedAttributes = ['icon', 'aria-label', 'toggle', 'active', 'disabled'];

    render() {
        super.render();
        this.button.className = 'mr-action mr-action--icon';
        const label = this.getAttribute('aria-label')?.trim();
        if (label) {
            this.button.setAttribute('aria-label', label);
        } else {
            this.button.removeAttribute('aria-label');
            this.button.disabled = true;
        }
        this.label.hidden = true;
        this.renderPressed(this.hasAttribute('toggle') || this.hasAttribute('active'));
    }
}

class MrCategoryChip extends ActionControl {
    static observedAttributes = ['label', 'icon', 'active', 'disabled'];

    render() {
        super.render();
        this.button.className = 'mr-action mr-action--chip';
        this.renderPressed(true);
    }
}

class MrBadge extends HTMLElement {
    static observedAttributes = ['label', 'variant'];

    constructor() {
        super();
        this.badge = document.createElement('span');
    }

    connectedCallback() {
        this.append(this.badge);
        this.render();
    }

    attributeChangedCallback() {
        this.render();
    }

    render() {
        const variant = this.getAttribute('variant');
        const style = ['stock', 'sold-out', 'count'].includes(variant) ? variant : 'highlight';
        this.badge.className = `mr-badge mr-badge--${style}`;
        this.badge.textContent = this.getAttribute('label') ?? '';
    }
}

customElements.define('mr-button', MrButton);
customElements.define('mr-icon-button', MrIconButton);
customElements.define('mr-category-chip', MrCategoryChip);
customElements.define('mr-badge', MrBadge);
