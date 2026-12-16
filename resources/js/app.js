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
