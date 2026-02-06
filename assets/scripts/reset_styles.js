export const reset_syles = new CSSStyleSheet();
reset_syles.replaceSync(`
    * {
        box-sizing: border-box;
        transition-behavior: allow-discrete !important;
    }
    button {
        cursor: pointer;
        font: inherit;
    }
`);