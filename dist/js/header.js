document.addEventListener("DOMContentLoaded", () => {
    initHeaderMenu();
});

function initHeaderMenu() {
    const nav = document.querySelector(".main-nav");
    const toggle = document.querySelector(".menu-toggle");
    const menu = document.getElementById("primary-menu");

    if (!nav || !toggle || !menu) return;

    const openMenu = () => setMenuState(nav, toggle, true);
    const closeMenu = () => setMenuState(nav, toggle, false);
    const toggleMenu = () => setMenuState(nav, toggle, !nav.classList.contains("is-open"));

    bindMenuToggle(toggle, toggleMenu);
    createCloseButton(menu, closeMenu);
    bindSubmenuToggles(menu);
}

/* Sætter åben/luk state */
function setMenuState(nav, toggleBtn, isOpen) {
    nav.classList.toggle("is-open", isOpen);
    toggleBtn.setAttribute("aria-expanded", isOpen ? "true" : "false");
}

/* Klik på burger */
function bindMenuToggle(toggleBtn, onToggle) {
    toggleBtn.addEventListener("click", onToggle);
}

/* Close-ikon øverst venstre i off-canvas */
function createCloseButton(menuEl, onClose) {
    // Undgå at indsætte den flere gange
    if (menuEl.querySelector(".menu-close")) return;

    const closeBtn = document.createElement("button");
    closeBtn.type = "button";
    closeBtn.className = "menu-close";
    closeBtn.setAttribute("aria-label", "Luk menu");

    closeBtn.innerHTML = `<span class="menu-close__icon" aria-hidden="true"></span>`;

    menuEl.prepend(closeBtn);
    closeBtn.addEventListener("click", onClose);
}

/* Submenu toggles (mobil/tablet) */
function bindSubmenuToggles(menuEl) {
    const triggers = menuEl.querySelectorAll(".submenu-trigger");

    triggers.forEach((btn) => {
        const li = btn.closest(".menu-item-has-children");
        if (!li) return;

        btn.addEventListener("click", () => {
            const isOpen = li.classList.toggle("is-open");
            btn.setAttribute("aria-expanded", isOpen ? "true" : "false");
        });
    });
}