const form = document.querySelector('#pledge form');

if (form) {
    // Live preview card: input id -> preview id + placeholder text
    [
        ['company', 'preview-name', 'Your company'],
        ['industry', 'preview-industry', 'Your industry'],
        ['tagline', 'preview-tagline', 'Your tagline'],
    ].forEach(([inputId, previewId, fallback]) => {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        const update = () => preview.textContent = input.value.trim() || fallback;
        input.addEventListener('input', update);
        update();
    });
}
