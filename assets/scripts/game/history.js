import { reset_syles } from "./../reset_styles.js";

// -- GAME-HISTORY

const history_styles = new CSSStyleSheet();
history_styles.replaceSync(`
    :host {
        --line-clr: canvasText;
        --line-bg: canvas;

        resize: both;
        direction: rtl;
        display: grid;
        width: 50ch;
        min-width: min(100%, 50ch);
        max-width: 100%;
        height: 5lh;
        min-height: 5lh;
        margin-inline-end: auto;
        line-height: 1.3;
        overflow: clip scroll;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scroll-padding: 20px;
    }
    ol {
        direction: ltr;
        min-height: 100%;
        height: fit-content;
        width: 100%;
        padding-block: 1ch;
        padding-inline: 2ch;
        margin-block: 0;
    }
    li {
        color: var(--line-clr);
        background: var(--line-bg);
        font-size: 1em;

        &::marker {
            color: transparent;
        }
    }
`);

export class ScrollingHistory extends HTMLElement {
    #list;

    constructor() {
        super();
        this.attachShadow({ mode: "open" });
        this.shadowRoot.adoptedStyleSheets = [ reset_syles, history_styles ];
        this.#list = document.createElement("ol");
        this.#list.setAttribute("part", "history-list");
        this.shadowRoot.appendChild(this.#list);
    }
    add_line(_text, _scroll = true) {
        const list_item = document.createElement("li");
        const output = document.createElement("output");
        output.innerText = _text;
        output.setAttribute("aria-live", "polite");
        list_item.append(output);
        this.#list.append(list_item);
        if(_scroll)
            this.#list.scrollIntoView( { block: "end", container: "nearest", behavior: "smooth" });
    }
    clear() { this.#list.innerHTML = ""; }
}

customElements.define("game-history", ScrollingHistory);