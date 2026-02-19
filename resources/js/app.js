import "../css/app.css";
import "./bootstrap";
import Alpine from "alpinejs";

document.addEventListener("alpine:init", () => {
    Alpine.data("darkMode", () => ({
        dark: window.__INITIAL_DARK_MODE__ || false,

        toggle() {
            this.dark = !this.dark;
            this.updateTheme();
        },

        updateTheme() {
            if (this.dark) {
                document.documentElement.classList.add("dark");
                localStorage.setItem("darkMode", "true");
            } else {
                document.documentElement.classList.remove("dark");
                localStorage.setItem("darkMode", "false");
            }
        },
    }));

    Alpine.store("sidebar", {
        open: false,
        collapsed: window.__INITIAL_SIDEBAR_COLLAPSED__ || false,
    });
});

window.Alpine = Alpine;
Alpine.start();

/*
 * After Alpine has fully initialized and rendered the first frame,
 * remove 'no-transition' from body so all future interactions animate.
 * Double rAF ensures the browser has painted the correct state first.
 */
requestAnimationFrame(() => {
    requestAnimationFrame(() => {
        document.body.classList.remove("no-transition");
    });
});
