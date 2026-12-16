// Live "time ago" labels: "a second ago", "5 minutes ago", "2 weeks ago", "a year ago".
// One shared clock ticks every second, so many labels still run a single timer.

const UNITS = [
    [365 * 86400, 'year', 'a'],
    [30 * 86400, 'month', 'a'],
    [7 * 86400, 'week', 'a'],
    [86400, 'day', 'a'],
    [3600, 'hour', 'an'],
    [60, 'minute', 'a'],
    [1, 'second', 'a'],
];

function timeAgoLabel(seconds) {
    for (const [size, unit, article] of UNITS) {
        const count = Math.floor(seconds / size);
        if (count === 1) return `${article} ${unit} ago`;
        if (count > 1) return `${count} ${unit}s ago`;
    }

    return 'just now';
}

export default function timeAgo(Alpine) {
    const clock = Alpine.reactive({ now: Date.now() });
    setInterval(() => (clock.now = Date.now()), 1000);

    Alpine.data('timeAgo', (iso) => ({
        joined: Date.parse(iso),

        get seconds() {
            return Math.max(0, (clock.now - this.joined) / 1000);
        },

        get isNew() {
            return this.seconds < 86400;
        },

        init() {
            const el = this.$refs.label;

            // Swap the text only when it changes, replaying the soft fade-in (see app.css).
            Alpine.effect(() => {
                const label = timeAgoLabel(this.seconds);
                if (label === el.textContent) return;

                el.textContent = label;
                el.classList.remove('time-ago-tick');
                void el.offsetWidth;
                el.classList.add('time-ago-tick');
            });
        },
    }));
}
