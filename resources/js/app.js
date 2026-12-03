import './bootstrap';
import Chart from 'chart.js/auto';

window.Chart = Chart;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-copy-token]').forEach((button) => {
        button.addEventListener('click', async () => {
            const token = button.dataset.copyToken;
            try {
                await navigator.clipboard.writeText(token);
                button.textContent = 'Tersalin';
                window.setTimeout(() => { button.textContent = 'Salin'; }, 1400);
            } catch {
                window.prompt('Salin token:', token);
            }
        });
    });

    document.querySelectorAll('[data-toggle-row]').forEach((button) => {
        button.addEventListener('click', () => {
            const panel = document.getElementById(button.dataset.toggleRow);
            const open = panel.classList.toggle('hidden') === false;
            button.setAttribute('aria-expanded', String(open));
        });
    });
});
