import "@hotwired/turbo";
import "../css/app.css";
import "./bootstrap";
import "./echo";
import { Livewire, Alpine } from "../../vendor/livewire/livewire/dist/livewire.esm";
import Collapse from "@alpinejs/collapse";
import html2canvas from "html2canvas";
import { jsPDF } from "jspdf";

window.html2canvas = html2canvas;
window.jsPDF = jsPDF;

const AlpineInstance = window.Alpine || Alpine;

if (!window.__APP_ALPINE_COLLAPSE_INSTALLED__) {
    AlpineInstance.plugin(Collapse);
    window.__APP_ALPINE_COLLAPSE_INSTALLED__ = true;
}

const registerAlpineState = () => {
    if (window.__APP_ALPINE_STATE_REGISTERED__) {
        return;
    }

    window.__APP_ALPINE_STATE_REGISTERED__ = true;

    /* ---- 2-mode theme switcher (light / dark) ---- */
    AlpineInstance.data("themeMode", () => ({
        mode: window.__INITIAL_THEME_MODE__ || window.__DEFAULT_THEME_MODE__ || "light",
        previousMode: window.__INITIAL_THEME_MODE__ || window.__DEFAULT_THEME_MODE__ || "light",
        modes: ["light", "dark"],

        get modeIndex() {
            return this.modes.indexOf(this.mode);
        },

        setMode(newMode) {
            if (newMode === this.mode) return;
            this.previousMode = this.mode;
            this.mode = newMode;
            const html = document.documentElement;
            html.classList.remove("dark", "dim");
            if (newMode === "dark") {
                html.classList.add("dark");
            }
            localStorage.setItem("themeMode", newMode);
        },
    }));

    /* ---- Backward compat: darkMode (guest layout etc.) ---- */
    AlpineInstance.data("darkMode", () => ({
        dark: window.__INITIAL_THEME_MODE__ === "dark",

        toggle() {
            const html = document.documentElement;
            if (html.classList.contains("dark")) {
                html.classList.remove("dark", "dim");
                localStorage.setItem("themeMode", "light");
                this.dark = false;
            } else {
                html.classList.add("dark");
                localStorage.setItem("themeMode", "dark");
                this.dark = true;
            }
        },
    }));

    if (!AlpineInstance.store("sidebar")) {
        AlpineInstance.store("sidebar", {
            open: false,
            collapsed: window.__INITIAL_SIDEBAR_COLLAPSED__ || false,
        });
    }
};

document.addEventListener("alpine:init", registerAlpineState);

if (!window.__APP_LIVEWIRE_BOOTSTRAPPED__) {
    window.Alpine = AlpineInstance;

    if (window.livewireScriptConfig !== undefined) {
        Livewire.start();
    } else {
        AlpineInstance.start();
    }

    window.__APP_LIVEWIRE_BOOTSTRAPPED__ = true;
}

registerAlpineState();

/*
 * Wait until the page is fully loaded before enabling transitions.
 * This avoids early layout forcing while styles are still being applied.
 */
window.addEventListener("load", () => {
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            document.body.classList.remove("no-transition");
        });
    });
});
