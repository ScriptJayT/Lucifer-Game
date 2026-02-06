import { reset_syles } from "./../reset_styles.js";

// -- GAME-VISUALS

const visuals_styles = new CSSStyleSheet();
visuals_styles.replaceSync(`
    :host {
        --asset-w: max(15%, 100px);
        --asset-ar: 1;

        user-select: none;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1.5rem;
        padding-block: 1.5rem 2rem;
        padding-inline: 1.75rem;
    }

    .asset-wrapper {
        pointer-events: none;
        position: relative;
        isolation: isolate;
        display: grid;
        place-items: center;
        width: var(--asset-w);
        min-width: fit-content;
        height: fit-content;
        aspect-ratio: var(--asset-ar);
        box-shadow: 10px 10px 25px 0px #ddd;
        background: radial-gradient( circle at center, #fff, #eee );
        transition: opacity 300ms ease-in-out;

        &[hidden] {
            opacity: 0.25;
        }

        & > img {
            position: absolute;
            display: block;
            width: 100%;
            aspect-ratio: 1;
            rotate: -45deg;
        }
    }
`);

export class GameVisuals extends HTMLElement {
    #asset;
    #html_wrapper;

    constructor() {
        super();
        this.attachShadow({ mode: "open" });
        this.shadowRoot.adoptedStyleSheets = [ reset_syles, visuals_styles ];
        this.setAttribute("role", "presentation");
    }

    set_asset(_asset, _el = "div") {
        // this preloads the asset in the browser
        const tmp = new Image();
        tmp.src = _asset;

        this.#asset = _asset;
        this.#html_wrapper = _el;
        return this;
    }
    add(_count) {
        for (let _i = 1; _i <= _count; _i++) {
            const el = document.createElement(this.#html_wrapper);
            el.dataset.id = _i;
            el.classList.add("asset-wrapper");
            const img = document.createElement("img");
            img.src = this.#asset;
            el.append(img);
            this.shadowRoot.append(el);
        }
        return this;
    }
    clear() { this.shadowRoot.innerHTML = ""; }

    hideAsset($_count = 1) {
        const present = Array.from(this.shadowRoot.querySelectorAll(`.asset-wrapper:not([hidden])`));
        const to_hide = present.slice(0, $_count);
        to_hide.forEach(_el => _el.setAttribute("hidden", true));
    }
    hideAllAssets() {
        const to_hide = this.shadowRoot.querySelectorAll(`.asset-wrapper:not([hidden])`);
        to_hide.forEach(_el => _el.setAttribute("hidden", true));
    }
    showAsset($_count = 1) {
        const present = Array.from(this.shadowRoot.querySelectorAll(`.asset-wrapper[hidden]`));
        const to_show = present.slice(0, $_count);
        to_show.forEach(_el => _el.removeAttribute("hidden"));
    }
    showAllAssets() {
        const to_show = this.shadowRoot.querySelectorAll(`.asset-wrapper[hidden]`);
        to_show.forEach(_el => _el.removeAttribute("hidden"));
    }
}

customElements.define("game-visuals", GameVisuals);