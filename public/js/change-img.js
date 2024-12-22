const openModalButton = document.querySelector('.open-modal');
const modal = document.getElementById(openModalButton.getAttribute('data-modal-id'));
const closeButton = modal.querySelector('.close');

// Function to open the modal
openModalButton.addEventListener('click', () => {
    modal.classList.add('show');
    modal.style.display = 'block';
    modal.setAttribute('aria-hidden', 'false');
});

// Function to close the modal
closeButton.addEventListener('click', () => {
    modal.classList.remove('show');
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
});

// Close modal when clicking outside of it
window.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.classList.remove('show');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
    }
});