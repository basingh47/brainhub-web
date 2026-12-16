//
// Shows the time left until midnight, updated every second.
const countdown = document.querySelector('[data-countdown-today]');

if (countdown) {
    const update = () => {
        const now = new Date();
        const midnight = new Date(now);
        midnight.setHours(24, 0, 0, 0);

        const seconds = Math.floor((midnight - now) / 1000);
        const parts = [Math.floor(seconds / 3600), Math.floor(seconds / 60) % 60, seconds % 60];

        countdown.textContent = parts.map((part) => String(part).padStart(2, '0')).join(':');
    };

    update();
    setInterval(update, 1000);
}

// Theme switch: Light / Dark / Auto, remembered in this browser.
const themeButtons = document.querySelectorAll('[data-theme-option]');

const showTheme = () => {
    const choice = window.applyTheme?.();

    themeButtons.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.themeOption === choice)));
};

themeButtons.forEach((button) => {
    button.addEventListener('click', () => {
        localStorage.setItem('theme', button.dataset.themeOption);
        showTheme();
    });
});

// On Auto, follow the device when it changes.
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', showTheme);

showTheme();
