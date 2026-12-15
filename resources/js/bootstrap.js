import axios from "axios";
import Alpine from "alpinejs";

window.axios = axios;
window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

const THEME_COOKIE = "theme";
const THEMES = ["system", "light", "dark"];

const readCookie = (name) => {
    const match = document.cookie
        .split("; ")
        .find((cookie) => cookie.startsWith(`${name}=`));

    return match
        ? decodeURIComponent(match.split("=").slice(1).join("="))
        : null;
};

const writeCookie = (name, value) => {
    document.cookie = `${name}=${encodeURIComponent(value)}; path=/; max-age=${60 * 60 * 24 * 365}; SameSite=Lax`;
};

const prefersDark = () =>
    window.matchMedia("(prefers-color-scheme: dark)").matches;

window.isDarkTheme = (theme) =>
    theme === "dark" || (theme === "system" && prefersDark());

window.toastStack = (initial = []) => ({
    items: [],
    nextId: 1,

    init() {
        initial.forEach((toast) => this.push(toast));
    },

    push({ type = "info", message = "", duration = 5000 }) {
        if (!message) {
            return;
        }

        const id = this.nextId++;

        this.items.push({ id, type, message });

        if (duration > 0) {
            window.setTimeout(() => this.remove(id), duration);
        }
    },

    remove(id) {
        this.items = this.items.filter((item) => item.id !== id);
    },
});

window.resetTokenCountdown = (expiresAt) => ({
    remaining: 0,
    timer: null,

    init() {
        if (!expiresAt) {
            return;
        }

        this.tick();
        this.timer = window.setInterval(() => this.tick(), 1000);
    },

    tick() {
        const difference = new Date(expiresAt).getTime() - Date.now();

        this.remaining = Math.max(0, Math.ceil(difference / 1000));

        if (this.remaining === 0) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    get expired() {
        return this.remaining <= 0;
    },

    get formatted() {
        const minutes = Math.floor(this.remaining / 60);
        const seconds = this.remaining % 60;

        return `${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
    },

    destroy() {
        if (this.timer) {
            window.clearInterval(this.timer);
        }
    },
});

window.tooltipLayer = () => ({
    visible: false,
    text: "",
    top: -9999,
    left: -9999,
    activeTarget: null,

    init() {
        this.onPointerOver = (event) => {
            const target = event.target.closest?.("[data-tooltip]");

            if (!target || target === this.activeTarget) {
                return;
            }

            this.show(target);
        };

        this.onPointerOut = (event) => {
            const target = event.target.closest?.("[data-tooltip]");

            if (!target || target !== this.activeTarget) {
                return;
            }

            if (event.relatedTarget && target.contains(event.relatedTarget)) {
                return;
            }

            this.hide();
        };

        this.onFocusIn = (event) => {
            const target = event.target.closest?.("[data-tooltip]");

            if (target) {
                this.show(target);
            }
        };

        this.onFocusOut = (event) => {
            const target = event.target.closest?.("[data-tooltip]");

            if (target && target === this.activeTarget) {
                this.hide();
            }
        };

        this.onKeydown = (event) => {
            if (event.key === "Escape") {
                this.hide();
            }
        };

        this.onScroll = () => this.hide();

        document.addEventListener("pointerover", this.onPointerOver);
        document.addEventListener("pointerout", this.onPointerOut);
        document.addEventListener("pointerdown", this.onScroll);
        document.addEventListener("click", this.onScroll);
        document.addEventListener("focusin", this.onFocusIn);
        document.addEventListener("focusout", this.onFocusOut);
        document.addEventListener("keydown", this.onKeydown);
        window.addEventListener("scroll", this.onScroll, true);
        window.addEventListener("resize", this.onScroll);
    },

    show(target) {
        const text = target.getAttribute("data-tooltip");

        if (!text) {
            return;
        }

        this.activeTarget = target;
        this.text = text;
        this.visible = true;

        this.$nextTick(() => {
            const tooltip = this.$refs.tooltip;

            if (!tooltip) {
                return;
            }

            const rect = target.getBoundingClientRect();
            const tooltipRect = tooltip.getBoundingClientRect();
            const margin = 8;
            let top = rect.top - tooltipRect.height - margin;

            if (top < margin) {
                top = rect.bottom + margin;
            }

            let left = rect.left + rect.width / 2 - tooltipRect.width / 2;

            left = Math.min(
                Math.max(left, margin),
                window.innerWidth - tooltipRect.width - margin,
            );

            this.top = top;
            this.left = left;
        });
    },

    hide() {
        this.visible = false;
        this.activeTarget = null;
    },
});

Alpine.store("theme", {
    value: "system",

    init() {
        const stored = readCookie(THEME_COOKIE);

        this.value = THEMES.includes(stored) ? stored : "system";
        this.apply();

        window
            .matchMedia("(prefers-color-scheme: dark)")
            .addEventListener("change", () => {
                if (this.value === "system") {
                    this.apply();
                }
            });
    },

    set(value) {
        if (!THEMES.includes(value)) {
            return;
        }

        this.value = value;
        writeCookie(THEME_COOKIE, value);
        this.apply();
    },

    apply() {
        const dark = window.isDarkTheme(this.value);

        document.documentElement.classList.toggle("dark", dark);
        document.documentElement.style.colorScheme = dark ? "dark" : "light";
    },
});

window.Alpine = Alpine;
Alpine.start();
