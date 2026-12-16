// Live "time ago" labels: "a second ago", "5 minutes ago", "2 weeks ago", "a year ago".
// One shared clock ticks every second, so a page with many labels still runs a single timer.
// Keep the wording in sync with resources/views/components/time-ago.blade.php (first paint).

const SECOND = 1000;
const MINUTE = 60 * SECOND;
const HOUR = 60 * MINUTE;
const DAY = 24 * HOUR;
const WEEK = 7 * DAY;
const MONTH = 30 * DAY;
const YEAR = 365 * DAY;

const UNITS = [
    [YEAR, 'year', 'a'],
    [MONTH, 'month', 'a'],
    [WEEK, 'week', 'a'],
    [DAY, 'day', 'a'],
    [HOUR, 'hour', 'an'],
    [MINUTE, 'minute', 'a'],
    [SECOND, 'second', 'a'],
];

export function timeAgoLabel(date, now = Date.now()) {
    const elapsed = Math.max(0, now - date.getTime());

    if (elapsed < SECOND) {
        return 'just now';
    }

    for (const [size, unit, article] of UNITS) {
        const count = Math.floor(elapsed / size);
        if (count >= 1) {
            return count === 1 ? `${article} ${unit} ago` : `${count} ${unit}s ago`;
        }
    }

    return 'just now';
}

export default function timeAgo(Alpine) {
    const clock = Alpine.reactive({ now: Date.now() });
    setInterval(() => (clock.now = Date.now()), SECOND);

    Alpine.data('timeAgo', (iso) => ({
        date: new Date(iso),
        label: '',

        init() {
            this.label = timeAgoLabel(this.date, clock.now);

            Alpine.effect(() => {
                const next = timeAgoLabel(this.date, clock.now);
                if (next === this.label) {
                    return;
                }

                this.label = next;

                // Replay the soft fade so each change glides in instead of snapping.
                const el = this.$refs.label;
                if (el) {
                    el.classList.remove('time-ago-tick');
                    void el.offsetWidth;
                    el.classList.add('time-ago-tick');
                }
            });
        },

        get isNew() {
            return clock.now - this.date.getTime() < DAY;
        },
    }));
}
