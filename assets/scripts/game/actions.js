import { reset_syles } from "./../reset_styles.js";

// -- GAME-ACTIONS

const action_styles = new CSSStyleSheet();
action_styles.replaceSync(`
    :host { user-select: none; }

    button {
        border: none;
        transition: 200ms ease-in-out;
        transition-property: opacity, filter;

        & + & { border-inline-start: 1px solid; }

        &[inert] {
            opacity: 0.5;
            filter: contrast(0.5);
        }
        &:is(:hover, :focus-visible) { filter: invert(); }
    }
`);

export class GameActions extends HTMLElement {
    #event_signal;

    constructor() {
        super();
        this.attachShadow({ mode: "open" });
        this.shadowRoot.adoptedStyleSheets = [ reset_syles, action_styles ];
        this.#event_signal = new AbortController();
    }
    disconnectedCallback() { this.#event_signal.abort(); }

    disable(_query_string) {
        this.shadowRoot
            .querySelectorAll(_query_string)
            .forEach(_el => _el.inert = true);
    }
    enable(_query_string) {
        this.shadowRoot
            .querySelectorAll(_query_string)
            .forEach(_el => _el.inert = false);
    }

    add_btn(_text, _callable = null) {
        const btn = document.createElement("button");
        btn.dataset.fn = "submit";
        btn.innerText = _text;
        if(_callable) btn.addEventListener(
            "click", _e => _callable(_e),
            { signal: this.#event_signal.signal }
        );
        this.shadowRoot.append(btn);
        return btn;
    }
    clear() {
        this.#event_signal.abort();
        this.shadowRoot.innerHTML = "";
        this.#event_signal = new AbortController();
    }
}

customElements.define("game-actions", GameActions);