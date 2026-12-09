const form = document.querySelector('#pledge form');

if (form) {
    const amountInput = document.getElementById('amount');
    const amountButtons = form.querySelectorAll('[data-amount]');
    const goal = Number(form.dataset.goal);
    const raised = Number(form.dataset.raised);

    const fullMoney = new Intl.NumberFormat('en-US', {style: 'currency', currency: 'USD', maximumFractionDigits: 0});
    const shortMoney = new Intl.NumberFormat('en-US', {
        style: 'currency', currency: 'USD', notation: 'compact', maximumFractionDigits: 1,
    });

    function updatePledge() {
        const amount = Math.max(0, parseInt(amountInput.value, 10) || 0);
        const total = raised + amount;
        const percent = Math.min(100, Math.floor(total / goal * 100));
        const left = Math.max(0, goal - total);

        amountButtons.forEach(button => {
            button.setAttribute('aria-pressed', String(Number(button.dataset.amount) === amount));
        });

        document.getElementById('pledge-label').textContent = fullMoney.format(amount);
        document.getElementById('contribution').textContent = '+' + fullMoney.format(amount);
        document.getElementById('goal-bar').value = percent;
        document.getElementById('goal-bar').textContent = percent + '%';
        document.getElementById('new-total').textContent = shortMoney.format(total);
        document.getElementById('goal-pct').textContent = percent + '% of goal';
        document.getElementById('remaining').textContent = left > 0
            ? 'Still ' + shortMoney.format(left) + ' to go'
            : 'This pledge reaches the goal!';
    }

    amountButtons.forEach(button => {
        button.addEventListener('click', () => {
            amountInput.value = button.dataset.amount;
            updatePledge();
        });
    });
    amountInput.addEventListener('input', updatePledge);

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

    updatePledge();
}
