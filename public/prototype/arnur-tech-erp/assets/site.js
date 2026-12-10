const header = document.querySelector('.site-header');
const menu = document.querySelector('.menu-trigger');
const nav = document.getElementById('navigasi');

function setMenu(open) {
    menu.setAttribute('aria-expanded', String(open));
    nav.dataset.open = String(open);
}

menu.addEventListener('click', () => {
    setMenu(menu.getAttribute('aria-expanded') !== 'true');
});

nav.addEventListener('click', (event) => {
    if (event.target.closest('a')) setMenu(false);
});

document.addEventListener('click', (event) => {
    if (!header.contains(event.target)) setMenu(false);
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        menu.focus();
    }
});

const preview = document.querySelector('.preview-body');
const tabs = Array.from(preview.querySelectorAll('[role="tab"]'));
const rotationButton = document.querySelector('.preview-rotation');
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const rotationDelay = 5000;
let activeIndex = tabs.findIndex((tab) => tab.getAttribute('aria-selected') === 'true');
let rotationTimer;
let rotating = !reducedMotion.matches;
let pointerInside = false;

function scheduleRotation() {
    window.clearTimeout(rotationTimer);

    if (rotating && !pointerInside && !document.hidden) {
        rotationTimer = window.setTimeout(() => {
            if (!preview.contains(document.activeElement)) activateTab((activeIndex + 1) % tabs.length);
        }, rotationDelay);
    }
}

function activateTab(index) {
    if (index !== activeIndex) {
        activeIndex = index;
        preview.dataset.animated = '';

        tabs.forEach((tab, tabIndex) => {
            const selected = tabIndex === activeIndex;
            tab.setAttribute('aria-selected', String(selected));
            tab.tabIndex = selected ? 0 : -1;
            document.getElementById(tab.getAttribute('aria-controls')).hidden = !selected;
        });
    }

    scheduleRotation();
}

function updateRotationButton() {
    const label = rotating ? 'Jeda rotasi pratinjau' : 'Putar rotasi pratinjau';
    rotationButton.dataset.playing = String(rotating);
    rotationButton.setAttribute('aria-label', label);
    rotationButton.title = label;
    scheduleRotation();
}

rotationButton.addEventListener('click', () => {
    rotating = !rotating;
    updateRotationButton();
});

preview.addEventListener('pointerenter', (event) => {
    if (event.pointerType === 'touch') return;
    pointerInside = true;
    scheduleRotation();
});

preview.addEventListener('pointerleave', (event) => {
    if (event.pointerType === 'touch') return;
    pointerInside = false;
    scheduleRotation();
});

preview.addEventListener('focusin', () => {
    window.clearTimeout(rotationTimer);
});

preview.addEventListener('focusout', (event) => {
    if (!preview.contains(event.relatedTarget)) scheduleRotation();
});

reducedMotion.addEventListener('change', (event) => {
    if (!event.matches) return;
    rotating = false;
    updateRotationButton();
});

document.addEventListener('visibilitychange', scheduleRotation);

tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(index));
    tab.addEventListener('keydown', (event) => {
        const targets = {
            ArrowLeft: (index + tabs.length - 1) % tabs.length,
            ArrowRight: (index + 1) % tabs.length,
            Home: 0,
            End: tabs.length - 1,
        };
        if (!Object.hasOwn(targets, event.key)) return;

        event.preventDefault();
        const nextIndex = targets[event.key];
        activateTab(nextIndex);
        tabs[nextIndex].focus();
    });
});

rotationButton.hidden = false;
updateRotationButton();
