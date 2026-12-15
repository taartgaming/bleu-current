import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const modal = document.getElementById('impact-modal');
const openModal = document.getElementById('open-impact-modal');
const closeModal = document.getElementById('close-impact-modal');

if (modal && openModal && closeModal) {
    openModal.addEventListener('click', () => {
        modal.classList.add('is-open');
    });

    closeModal.addEventListener('click', () => {
        modal.classList.remove('is-open');
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.remove('is-open');
        }
    });
}
