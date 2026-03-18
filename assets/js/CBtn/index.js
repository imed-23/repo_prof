import style from './style.css' with {type: 'css'};

class CBtn extends HTMLElement {
    constructor () {
        super();
        this.attachShadow({ mode: 'open' });
    }

    static get observedAttributes () {
        return ['variant', 'size'];
    }

    render () {
        const variant = this.getAttribute('variant') || 'primary';
        const size = this.getAttribute('size') || 'medium';

        // 5. Génération du HTML et du CSS isolé
        this.shadowRoot.innerHTML = `
      <style>
        :host {
          display: inline-block;
        }

        ${style}
      </style>

      <button
        class="variant-${variant} size-${size}"
      >
        <slot></slot> </button>
    `;
    }

    connectedCallback () {
        this.render();
    }

    attributeChangedCallback (name, oldValue, newValue) {
        console.log(`Attribut changé : ${name} | ${oldValue} -> ${newValue}`);

        // Si on a déjà fait le premier rendu, on le met à jour
        if (this.shadowRoot.innerHTML !== '') {
            this.render();
        }
    }
}

customElements.define('c-btn', CBtn);