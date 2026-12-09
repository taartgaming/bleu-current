import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const amountInput = document.getElementById('donation-amount');
const frequencySelect = document.getElementById('donation-frequency');
const presetRadios = document.querySelectorAll('input[name="preset_amount"]');
const impactDescription = document.getElementById('impact-description');
const termsFrequency = document.getElementById('terms-frequency');
const submitSummary = document.getElementById('submit-summary');

const impactNotes = {
    '25': '€25 funds a crew for a day of collecting plastic waste from a vulnerable coastline.',
    '50': '€50 can help fund collection, research, and responsible plastic processing.',
    '75': '€75 helps run interceptors that catch plastic in rivers before it reaches the sea.',
    '100': '€100 pays for sorting and recycling so recovered plastic gets a second life.'
};

const frequencyLabels = {
    'one-time': 'one-time',
    'weekly': 'week',
    'monthly': 'month',
    'yearly': 'year'
};

function syncFormUI(amountValue) {
    const cleanAmount = Math.max(1, Number(amountValue) || 0);
    const freq = frequencySelect.value;

    presetRadios.forEach((radio) => {
        radio.checked = Number(radio.value) === cleanAmount;
    });

    impactDescription.textContent = impactNotes[String(cleanAmount)]
        || `€${cleanAmount} can help fund collection, research, and responsible plastic processing.`;

    termsFrequency.textContent = freq;
    submitSummary.textContent = freq === 'one-time'
        ? `€${cleanAmount} once`
        : `€${cleanAmount} / ${frequencyLabels[freq]}`;
}

presetRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
        if (radio.checked) {
            amountInput.value = radio.value;
            syncFormUI(radio.value);
        }
    });
});

amountInput.addEventListener('input', () => syncFormUI(amountInput.value));
frequencySelect.addEventListener('change', () => syncFormUI(amountInput.value));

document.querySelectorAll('[data-choose-amount]').forEach((link) => {
    link.addEventListener('click', () => {
        const chosen = link.dataset.chooseAmount;
        amountInput.value = chosen;
        syncFormUI(chosen);
    });
});
