// Styled replacement for window.alert / confirm / prompt (markup: resources/views/components/dialog.blade.php).
// Each call returns a Promise:
//   await dialog.alert('Something went wrong')                 -> undefined
//   await dialog.confirm('Delete this?', { danger: true })      -> true | false
//   await dialog.prompt('Link address', { value: 'https://' })  -> string | null (cancelled)
//
// Forms with a data-confirm="…" attribute ask for confirmation before they submit.

const defaults = {
    open: false,
    type: 'alert',
    title: '',
    message: '',
    value: '',
    placeholder: '',
    confirmLabel: 'OK',
    cancelLabel: 'Cancel',
    danger: false,
};

let store = null;
let resolveCurrent = null;
let returnFocusTo = null;

const show = (type, message, options = {}) =>
    new Promise((resolve) => {
        // A new dialog replaces one that is still open; that one counts as cancelled.
        if (resolveCurrent) {
            store.close(false);
        }

        returnFocusTo = document.activeElement;
        resolveCurrent = resolve;

        Object.assign(store, defaults, {
            type,
            message,
            confirmLabel: type === 'confirm' && options.danger ? 'Delete' : 'OK',
            ...options,
            open: true,
        });
    });

export const dialog = {
    alert: (message, options) => show('alert', message, options),
    confirm: (message, options) => show('confirm', message, options),
    prompt: (message, options) => show('prompt', message, options),
};

export default (Alpine) => {
    store = Alpine.reactive({
        ...defaults,

        // confirmed: true for the main button / Enter, false for Cancel / Escape / backdrop.
        close(confirmed) {
            if (!this.open) {
                return;
            }

            const result = this.type === 'prompt'
                ? (confirmed ? this.value : null)
                : this.type === 'confirm' ? confirmed : undefined;

            this.open = false;

            const resolve = resolveCurrent;
            resolveCurrent = null;
            resolve?.(result);

            returnFocusTo?.focus?.({ preventScroll: true });
            returnFocusTo = null;
        },
    });

    Alpine.store('dialog', store);
    window.dialog = dialog;

    document.addEventListener('submit', async (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) {
            return;
        }

        event.preventDefault();

        const ok = await dialog.confirm(form.dataset.confirm, {
            title: form.dataset.confirmTitle ?? 'Are you sure?',
            confirmLabel: form.dataset.confirmButton ?? 'Delete',
            danger: true,
        });

        if (ok) {
            form.dataset.confirmed = '1';
            form.requestSubmit(event.submitter);
        }
    });
};
